<?php

namespace App;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use App\Helpers\Helpers;
use GuzzleHttp\Cookie\CookieJar;
use App\Helpers\AppHelper;
use App\Models\AnalisaPenyedia;
use Carbon\Carbon;
use App\Models\Tender;
use App\Models\User;
use App\Models\Fokus;
use App\Models\Notification;
use App\Models\Lpse;
use App\Models\Penyedia;
use App\Models\TenderDetail;
use App\Models\TenderKeyword;
use Illuminate\Database\Eloquent\Collection;
use DOMDocument;
use DOMXPath;

class ScrapeTenderV1
{
    protected Collection $lpses;
    /**
     * Create a new class instance.
     */
    public function __construct(Collection $lpses)
    {
        $this->lpses = $lpses;
    }

    /**
     * Run Tender Scraper
     */
    public function run()
    {
        $tahun = Carbon::now()->format('Y');
        foreach ($this->lpses as $lpse) {
            try {
                if($lpse->link != null and $lpse->state == true and $lpse->scrape == false){

                    if(!Http::get($lpse->link)->successful()){
                        
                        // skip if the lpse link is not valid
                        Helpers::createErrorLog('Link : ' . $lpse->link . ' : ' . 'Link LPSE tidak dapat diakses', null);

                        continue;
                    }

                    $cookiejar = new CookieJar();// initial request to set some cookies
                    $client = Http::baseUrl($lpse->link)
                            ->withOptions(['cookies' => $cookiejar])
                            ->withoutRedirecting()
                            ->timeout(10)
                            ->connectTimeout(5)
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
                        'Referer' => $lpse->link. '/lelang?kategoriId=&tahun=2026&instansiId=&rekanan=&kontrak_status=&kontrak_tipe=',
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

                    $respon = $client->withHeaders($headers)->asForm()->withoutVerifying()->post('/dt/lelang?rekanan=&tahun=' . $tahun .'&instansiId=', $this->setparams($token));
                    if(is_array($respon->json())){
                        $this->save($respon->json(), $lpse);
                    }
                }

                sleep(1);
            }catch (\Exception $e) {
                // Log the error
                Helpers::createErrorLog('Link : ' . $lpse->link . ' : ' . $e->getMessage(), $e->getTraceAsString());
                continue;
            }
        }
    }

    public function save( array $datas, Lpse $lpse){
        foreach ($datas['data'] as $data) {
            try {
                $slug = preg_replace('/<span[^>]*>.*?<\/span>/is', '', $data[1]);
                $tender = Tender::updateOrCreate(
                    [
                        'tender_id' => $data[0]
                    ],
                    [
                        'lpse_id' => $lpse->id,
                        'nama_lpse' => $data[2],
                        'nama_paket' => Str::limit($data[1], 490),
                        'slug' => Str::limit(
                            Str::slug($data[0] . ' ' . $slug),
                            250
                        ),
                        
                        'tahap_tender' => $this->sortTahapTender($data[3]),
                        'hps' => static::nominal($data[4]),
                        'metode_pengadaan' => $data[5],
                        'metode_pemilihan' => $data[6],
                        'metode_evaluasi' => $data[7],
                        'kategori' => $data[8],
                        'tahun' => Carbon::now()->format('Y'),
                        'nilai_kontrak' => $data[10],
                    ]
                );
                if($tender->wasRecentlyCreated){
                    $this->notificationTender($tender, $lpse->id);
                    // update jumlah paket dan Pagu LPSE
                    $lpse = Lpse::find($lpse->id);
                    $lpse->jumlah_paket += 1;
                    $lpse->jumlah_pagu += $tender->hps;
                    $lpse->save();
                }

                // scrape tender detail
                $this->detailtender($data, $lpse, $tender);
                
            } catch (\Throwable $e) {
                Helpers::createErrorLog('Tender ID : ' . $data[0] . ' : ' . $e->getMessage(), $e->getTraceAsString());
                continue;
            }
        }
    }

    public function notificationTender(Tender $tender, int $lpse_id)
    {
        $users = User::where('masa_berlaku', '>=', Carbon::now())
            ->get();

        $users->each(function ($user) use ($tender, $lpse_id){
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
                    'Tender Gagal', 
                    'Tender Sudah Selesai', 
                    'Tender Batal',
                    'Seleksi Batal',
                    'Seleksi Gagal'
                    ])) {
                    // Create notifications for the user
                    if($user->notif_telegram_tender){
                        Notification::create([
                            'channel' => 'telegram',
                            'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                            'tender_id' => $tender->tender_id,
                        ]);
                    }

                    if($user->notif_email_tender){
                        Notification::create([
                            'channel' => 'email',
                            'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                            'tender_id' => $tender->tender_id,
                        ]);
                    }

                    if($user->notif_whatsapp_tender){
                        Notification::create([
                            'channel' => 'whatsapp',
                            'user_id' => $user->id, // Assuming user_id 1 is the admin or system user
                            'tender_id' => $tender->tender_id,
                        ]);
                    }
                }
            }
        });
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
            // $params['_']= time();
            // $params['tahun']= Carbon::now()->format('Y');

            return $params;
    }

    public static function nominal(string $data)
    {
        if(Str::endsWith($data, 'Jt')){
            $data = Str::replace(' Jt', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000;
            return $data;
        }elseif(Str::endsWith($data, 'M')){
            $data = Str::replace(' M', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000000;
            return $data;
        }elseif(Str::endsWith($data, 'T')){
            $data = Str::replace(' T', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000000000;
            return $data;
        }else{
            $data = Str::replace('Rp. ', '', $data);
            $data = Str::replace(',00','',$data);
            $data = (float) Str::replace('.','',$data);
            return $data;
        }
    }

    /**
     * Get Tender Detail
     */
    public function detailtender(array $data, Lpse $lpse, Tender $tender)
    {
        $cookieJar = new CookieJar();
        $kode = $data[0];
        $link = $lpse->link;
        $url = $link . '/lelang/'. $kode .'/pengumumanlelang';

        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);

        $html = $response->body();


        preg_match('/\/dl\/([a-f0-9]+)/i', $html, $dl);
        $download = $dl[1] ?? null;

        preg_match('/<th[^>]*>\s*Satuan Kerja\s*<\/th>\s*<td[^>]*>(.*?)<\/td>/s', $html, $matches);
        $satuanKerja = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Khusus Orang Asli Papua \(OAP\)\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $oap = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Nilai Pagu Paket\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $nilaiPagu = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Jenis Kontrak\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $jenisKontrak = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Lokasi Pekerjaan\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $lokasi = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Kualifikasi Usaha\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $kualifikasi = trim($matches[1] ?? '');

        preg_match('/<th[^>]*>\s*Nilai HPS Paket\s*<\/th>\s*<td[^>]*>\s*(.*?)\s*<\/td>/s', $html, $matches);
        $hps = trim($matches[1] ?? '');

        // update hps tender
        $tender->hps = $this->nominal($hps);
        $tender->save();
        // dd($this->nominal($hps));
        // get jadwal
        $jadwal = $this->jadwal($data,$lpse)[0]['rows'];
        $jadwalmulai = $jadwal[1][2];
        $jadwalakhir = end($jadwal)[3];

        // get pemenang
        $pemenang = $this->pemenang($data,$lpse)[1] ?? null;

        // get peserta
        $peserta = $this->peserta($data,$lpse) ?? 0;

        // simpan detail tender
        TenderDetail::updateOrCreate([
            'tender_id' => $kode
        ],[
            'uraian_singkat_pekerjaan' => $download,
            'satuan_kerja' => Str::limit($satuanKerja,255),
            'oap' => $oap === 'Tidak' ? false : true,
            'pagu' => (float) str_replace(
                    ['Rp.', '.', ','],
                    ['', '', '.'],
                    $nilaiPagu
                ),
            'jenis_kontrak' => Str::limit($jenisKontrak, 255),
            'lokasi_pekerjaan' => $lokasi,
            'kualifikasi_usaha' => Str::limit($kualifikasi,255),
            'peserta_tender' => $peserta,
            'mulai' => Carbon::createFromLocaleFormat(
                    'd F Y H:i',
                    'id',
                    $jadwalmulai
                )->format('Y-m-d H:i:s'),
            'sampai' => Carbon::createFromLocaleFormat(
                    'd F Y H:i',
                    'id',
                    $jadwalakhir
                )->format('Y-m-d H:i:s'),
            'pemenang' => is_null($pemenang) ? '' : Str::limit($pemenang['rows'][1][0] ?? '',255),
            'alamat_pemenang' => is_null($pemenang) ? '' : Str::limit($pemenang['rows'][1][1] ?? '',255),
            'harga_penawaran' => is_null($pemenang) ? 0 : (float) str_replace(
                    ['Rp.', '.', ','],
                    ['', '', '.'],
                    $pemenang['rows'][1][3]
                ) ?? 0
        ]);
    }

    /**
     * Get Data Jadwal
     */
    public function jadwal(array $data, Lpse $lpse){
        $cookieJar = new CookieJar();
        $url = $lpse->link . '/lelang/'.$data[0]. '/jadwal';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);
        return $this->extractTableValues($response->body());
    }

    /**
     * Get data Pemenang
     */
    public function pemenang(array $data, Lpse $lpse){
        $cookieJar = new CookieJar();
        $url = $lpse->link . '/evaluasi/'.$data[0]. '/pemenang';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);
        $pemenangs = $this->extractTableValues($response->body());
        if(count($pemenangs) >= 1){
            // update penyedia
            foreach ($pemenangs as $key => $pemenang) {
                if($key >= 1){
                    foreach ($pemenang['rows'] as $n => $winner) {
                        if($n >= 1){
                            $pt = Penyedia::updateOrCreate([
                                'nama_perusahaan' => Str::limit($winner[0],255),
                                'alamat' => Str::limit($winner[1],255),
                                'npwp' => $winner[2],
                            ]);
                            $pt->jumlah_pekerjaan += 1;
                            $pt->save();
                        }
                    }
                }
            }
        }
        return $pemenangs;
    }

    /**
     * Get data Peserta
     */
    public function peserta(array $data, Lpse $lpse)
    {
        $cookieJar = new CookieJar();
        $url = $lpse->link . '/lelang/'.$data[0]. '/peserta';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);

        $pesertas = $this->extractTableValues($response->body());
        // dd($pesertas);
        if(count($pesertas)){
            foreach ($pesertas[0]['rows'] as $key => $peserta) {
                if($key >= 1){
                    $penyedia = Penyedia::updateOrCreate([
                        'nama_perusahaan' => Str::limit($peserta[1],255),
                        'alamat' => '',
                        'npwp' => $peserta[2],
                    ]);

                    // masukan ke tabel analisa
                    if($peserta[3] !== '')
                        {
                            AnalisaPenyedia::create([
                                'tender_id' => $data[0],
                                'penyedia_id' => $penyedia->id,
                                'harga_penawaran' => static::nominal($peserta[3]),
                                'persentase' => (static::nominal($data[4]) - static::nominal($peserta[3]))/static::nominal($data[4])
                            ]);
                        }
                    // dd(static::nominal($peserta[3]), $data);
                }
            }
        }
        return count($pesertas);
    }

    protected function extractTableValues(string $html): array
    {
        $document = new DOMDocument();
        $previousValue = libxml_use_internal_errors(true);

        $document->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NOERROR | LIBXML_NOWARNING
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousValue);

        $xpath = new DOMXPath($document);
        $tables = $xpath->query('//table');
        $result = [];

        foreach ($tables as $tableIndex => $table) {
            $rows = $xpath->query('./tr | ./thead/tr | ./tbody/tr | ./tfoot/tr', $table);
            $tableRows = [];

            foreach ($rows as $row) {
                $cells = $xpath->query('./th | ./td', $row);
                $tableCells = [];

                foreach ($cells as $cell) {
                    $tableCells[] = $this->getCellText($cell);
                }

                $tableRows[] = $tableCells;
            }

            $result[] = [
                'table' => $tableIndex + 1,
                'rows' => $tableRows,
            ];
        }

        return $result;
    }

    protected function getCellText(\DOMNode $cell): string
    {
        $clone = $cell->cloneNode(true);
        $xpath = new DOMXPath($clone->ownerDocument);

        foreach ($xpath->query('.//table', $clone) as $nestedTable) {
            $nestedTable->parentNode?->removeChild($nestedTable);
        }

        foreach ($xpath->query('.//script | .//style', $clone) as $node) {
            $node->parentNode?->removeChild($node);
        }

        return $this->normalizeText($clone->textContent);
    }

    protected function normalizeText(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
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
