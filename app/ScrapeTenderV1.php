<?php

namespace App;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use App\Helpers\Helpers;
use GuzzleHttp\Cookie\CookieJar;
use App\Helpers\AppHelper;
use App\Helpers\TenderHelper;
use App\Models\AnalisaPenyedia;
use Carbon\Carbon;
use App\Models\Tender;
use App\Models\User;
use App\Models\Fokus;
use App\Models\NotificationTender;
use App\Models\Lpse;
use App\Models\Penyedia;
use App\Models\TenderDetail;
use App\Models\TenderKeyword;
use Illuminate\Database\Eloquent\Collection;


class ScrapeTenderV1
{
    protected Collection $lpses;
    protected int $tahun;
    /**
     * Create a new class instance.
     */
    public function __construct(Collection $lpses,int $tahun)
    {
        $this->lpses = $lpses;
        $this->tahun = $tahun;
    }

    /**
     * Run Tender Scraper
     */
    public function run()
    {
        foreach ($this->lpses as $lpse) {
            try {
                if($lpse->link != null and $lpse->state == true and $lpse->scrape == false){

                    $availability = $this->retryTransientRequests(
                        Http::timeout(10)->connectTimeout(5)
                    )->get($lpse->link);

                    if(!$availability->successful()){
                        
                        // skip if the lpse link is not valid
                        Helpers::createErrorLog('Line 48 - Link : ' . $lpse->link . ' : Link LPSE tidak dapat diakses (HTTP ' . $availability->status() . ')', null);

                        continue;
                    }

                    $cookiejar = new CookieJar();// initial request to set some cookies
                    $client = Http::baseUrl($lpse->link)
                            ->withOptions(['cookies' => $cookiejar])
                            ->withoutRedirecting()
                            ->timeout(10)
                            ->connectTimeout(5);

                    $client = $this->retryTransientRequests($client)
                            ->throw();

                    // get cookies from the initial request to /lelang
                    $headers = [
                        'Accept' => 'application/json, text/javascript, */*; q=0.01',
                        'Accept-Encoding' => 'gzip, deflate, br, zstd',
                        'Accept-Language' => 'id,id-ID;q=0.9,en-US;q=0.8,en;q=0.7,ms;q=0.6',
                        'Cache-Control' => 'no-cache',
                        // Cookie
                        'Dnt' => '1',
                        'Pragma' => 'no-cache',
                        'Priority' => 'u=1, i',
                        'Referer' => $lpse->link. '/lelang?kategoriId=&tahun=' . $this->tahun .'&instansiId=&rekanan=&kontrak_status=&kontrak_tipe=',
                        'Sec-Ch-Ua' => '"Not:A;Brand";v="8", "Chromium";v="138", "Google Chrome";v="138"',
                        'Sec-Ch-Ua-Mobile' => '?0',
                        'Sec-Ch-Ua-Platform' => '"Windows"',
                        'Sec-Fetch-Dest' => 'empty',
                        'Sec-Fetch-Mode' => 'cors',
                        'Sec-Fetch-Site'=> 'same-origin',
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3',
                        'X-Requested-With'=> 'XMLHttpRequest',
                    ];
                    $getcookies = $client->withHeaders($headers)->asForm()->withoutVerifying()
                    ->get('/lelang')
                    ->cookies();

                    $stringcookie = $getcookies->getCookieByName('SPSE_SESSION')?->getValue() ?? '';
                    $arrcookie = Str::of($stringcookie)->explode('=')->get(1, '');
                    $token = Str::replace('&___TS','',$arrcookie);

                    foreach ($getcookies as $ck) {
                        $cookiejar->setCookie($ck);
                    }

                    $respon = $client->withHeaders($headers)->asForm()->withoutVerifying()->post('/dt/lelang?rekanan=&tahun=' . $this->tahun .'&instansiId=', $this->setparams($token));
                    
                    if(is_array($respon->json())){
                        $this->save($respon->json(), $lpse);
                    }
                }

                sleep(1);
            }catch (\Exception $e) {
                // Log the error
                Helpers::createErrorLog('Line 102 - Link : ' . $lpse->link . ' : ' . $e->getMessage(), $e->getTraceAsString());
                continue;
            }
        }
    }

    public function save( array $datas, Lpse $lpse){
        if(count($datas['data']) === 0){
            return false;
        }
        foreach ($datas['data'] as $data) {
            if(count($data) == 0){
                continue;
            }
            try {
                $slug = preg_replace('/<span[^>]*>.*?<\/span>/is', '', $data[1]);
                $tender = Tender::updateOrCreate(
                    [
                        'tender_id' => $data[0] ?? 0
                    ],
                    [
                        'lpse_id' => $lpse->id,
                        'nama_lpse' => $data[2] ?? '',
                        'nama_paket' => Str::limit($data[1], 490),
                        'slug' => Str::limit(
                            Str::slug($data[0] ?? 0 . ' ' . $slug),
                            250
                        ),
                        
                        'tahap_tender' => $this->sortTahapTender($data[3] ?? ''),
                        'hps' => TenderHelper::nominal($data[4] ?? 0),
                        'metode_pengadaan' => $data[5] ?? '',
                        'metode_pemilihan' => $data[6] ?? '',
                        'metode_evaluasi' => $data[7] ?? '',
                        'kategori' => $data[8] ?? '',
                        'tahun' => $this->tahun,
                        'nilai_kontrak' => $data[10] ?? 0,
                    ]
                );
                if($tender->wasRecentlyCreated){
                    $this->notificationTender($tender);
                    // update jumlah paket dan Pagu LPSE
                    $lpse = Lpse::find($lpse->id);
                    $lpse->jumlah_paket += 1;
                    $lpse->jumlah_pagu += $tender->hps;
                    $lpse->save();
                }

                // scrape tender detail
                $detail = new DetailTenderApp($tender);
                $detail->getDetail();
                
            } catch (\Throwable $e) {
                Helpers::createErrorLog('Line 148 - Tender ID : ' . $data[0] . ' : ' . $e->getMessage(), $e->getTraceAsString());
                continue;
            }
        }
    }

    public function notificationTender(Tender $tender)
    {
        User::where('masa_berlaku', '>=', Carbon::now())
            ->lazyById(1000)
            ->each(function ($user) use ($tender){
                $keywords = Str::of($user->kata_kunci)->explode(',')
                    ->map(fn($keyword) => trim($keyword))
                    ->filter(fn($keyword) => !empty($keyword))
                    ->toArray();

                // insert fokus if the tender name contains any of the keywords
                if(Str::contains($tender->nama_paket, $keywords, ignoreCase: true)){
                    // kumpulkan yang sesuai keyword di tabel tender keyword
                    TenderKeyword::updateOrCreate(
                        [
                            'tender_id' => $tender->tender_id,
                            'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                        ],
                        [
                            'fokus' => false,
                        ]
                    );

                    // send notification telegram to user
                    if(!in_array($tender->tahap_tender, [
                        't.Tender Gagal', 
                        'u.Tender Sudah Selesai', 
                        's.Tender Batal',
                        'q.Seleksi Batal',
                        'r.Seleksi Gagal'
                        ])) {
                        // Create notifications for the user
                        if($user->notif_telegram_tender){
                            NotificationTender::create([
                                'channel' => 'telegram',
                                'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                                'tender_id' => $tender->tender_id,
                            ]);
                        }

                        if($user->notif_email_tender){
                            NotificationTender::create([
                                'channel' => 'email',
                                'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                                'tender_id' => $tender->tender_id,
                            ]);
                        }

                        if($user->notif_whatsapp_tender){
                            NotificationTender::create([
                                'channel' => 'whatsapp',
                                'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                                'tender_id' => $tender->tender_id,
                            ]);
                        }
                    }
                }
            }
        );
    }

    public function setparams(string $token)
    {
        $params = [];
            $params['draw'] = 1;
            $params['search[value]'] = '';
            $params['search[regex]'] = false;

        for ($i=0; $i <= 5 ; $i++) { 
            $params['columns[' . $i .'][data]'] = $i;
            $params['columns[' . $i .'][name]'] = '';
            if($i == 3){
                $params['columns[' . $i .'][searchable]'] = false;
                $params['columns[' . $i .'][orderable]'] = false;
            }else{
                $params['columns[' . $i .'][searchable]'] = true;
                $params['columns[' . $i .'][orderable]'] = true;
            }
            $params['columns[' . $i .'][search][value]'] = '';
            $params['columns[' . $i .'][search][regex]'] = false;
        }

            $params['order[0][column]']= 5;
            $params['order[0][dir]']= 'desc';
            $params['start']= 0;
            $params['length']= AppHelper::getScrapeItemTender();
            $params['search[value]']= '';
            $params['search[regex]']= false;
            $params['authenticityToken']= $token;
            $params['_']= time();

            return $params;
    }

    private function retryTransientRequests(PendingRequest $request): PendingRequest
    {
        return $request->retry(3, 1000, function ($exception) {
            return $exception instanceof ConnectionException
                || ($exception instanceof RequestException && $exception->response->serverError());
        });
    }


    protected function sortTahapTender(string $data)
    {
        $result = '';
        $data = Str::replace(' [...]','',$data);
        switch ($data) {
            case 'Pengumuman Prakualifikasi':
				$result = '1.Pengumuman Prakualifikasi';
				break;
			case 'Download Dokumen Kualifikasi':
				$result = '2.Download Dokumen Kualifikasi';
				break;
			case 'Penjelasan Dokumen Prakualifikasi':
				$result = '3.Penjelasan Dokumen Prakualifikasi';
				break;
			case 'Kirim Persyaratan Kualifikasi':
				$result = '4.Kirim Persyaratan Kualifikasi';
				break;
			case 'Evaluasi Dokumen Kualifikasi':
				$result = '5.Evaluasi Dokumen Kualifikasi';
				break;
			case 'Pembuktian Kualifikasi':
				$result = '6.Pembuktian Kualifikasi';
				break;
			case 'Penetapan Hasil Kualifikasi':
				$result = '7.Penetapan Hasil Kualifikasi';
				break;
			case 'Pengumuman Hasil Prakualifikasi':
				$result = '8.Pengumuman Hasil Prakualifikasi';
				break;
			case 'Masa Sanggah Prakualifikasi':
				$result = '9.Masa Sanggah Prakualifikasi';
				break;
			case 'Download Dokumen Pemilihan':
				$result = 'a.Download Dokumen Pemilihan';
				break;
			case 'Pemberian Penjelasan':
				$result = 'b.Pemberian Penjelasan';
				break;
			case 'Upload Dokumen Penawaran':
				$result = 'c.Upload Dokumen Penawaran';
				break;
			case 'Pembukaan dan Evaluasi Penawaran File I: Administrasi dan Teknis':
				$result = 'd.Pembukaan dan Evaluasi Penawaran File I: Administrasi dan Teknis';
				break;
			case 'Pengumuman Hasil Evaluasi Administrasi dan Teknis':
				$result = 'e.Pengumuman Hasil Evaluasi Administrasi dan Teknis';
				break;
			case 'Pembukaan dan Evaluasi Penawaran File II: Harga':
				$result = 'f.Pembukaan dan Evaluasi Penawaran File II: Harga';
				break;
			case 'Penetapan Pemenang':
				$result = 'g.Penetapan Pemenang';
				break;
			case 'Pengumuman Pemenang':
				$result = 'h.Pengumuman Pemenang';
				break;
			case 'Masa Sanggah':
				$result = 'i.Masa Sanggah';
				break;
			case 'Klarifikasi dan Negosiasi Teknis dan Biaya':
				$result = 'j.Klarifikasi dan Negosiasi Teknis dan Biaya';
				break;
			case 'Surat Penunjukan Penyedia Barang/Jasa':
				$result = 'k.Surat Penunjukan Penyedia Barang/Jasa';
				break;
			case 'Penandatanganan Kontrak':
				$result = 'l.Penandatanganan Kontrak';
				break;
			case 'Evaluasi Administrasi, Kualifikasi, Teknis, dan Harga':
				$result = 'm.Evaluasi Administrasi, Kualifikasi, Teknis, dan Harga';
				break;
			case 'Pembukaan dan Evaluasi Penawaran File I: Administrasi, Dokumen Kualifikasi, dan Teknis':
				$result = 'n.Pembukaan dan Evaluasi Penawaran File I: Administrasi, Dokumen Kualifikasi, dan Teknis';
				break;
			case 'Pembukaan Dokumen Penawaran':
				$result = 'o.Pembukaan Dokumen Penawaran';
				break;
			case 'Pengumuman Pascakualifikasi':
				$result = 'p.Pengumuman Pascakualifikasi';
				break;
			case 'Seleksi Batal':
				$result = 'q.Seleksi Batal';
				break;
			case 'Seleksi Gagal':
				$result = 'r.Seleksi Gagal';
				break;
			case 'Tender Batal':
				$result = 's.Tender Batal';
				break;
			case 'Tender Gagal':
				$result = 't.Tender Gagal';
				break;
			case 'Tender Sudah Selesai':
				$result = 'u.Tender Sudah Selesai';
				break;
			case 'Tidak Ada Jadwal':
				$result = 'v.Tidak Ada Jadwal';
				break;
            default:
                $result = $data;
                break;
        }
        return $result;
    }
}
