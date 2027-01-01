<?php

namespace App;

use App\Helpers\TenderHelper;
use App\Models\AnalisaPenyedia;
use App\Models\Penyedia;
use App\Models\Tender;
use App\Models\TenderDetail;
use Carbon\Carbon;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DetailTenderApp
{
    /**
     * Create a new class instance.
     */
    protected Tender $tender;
    public function __construct(Tender $tender)
    {
        //
        $this->tender = $tender;
    }

    /**
     * Get Tender Detail
     */
    public function getDetail()
    {
        $cookieJar = new CookieJar();
        $kode = $this->tender->tender_id;
        $link = $this->tender->lpse->link;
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
        $this->tender->hps = TenderHelper::nominal($hps);
        $this->tender->save();
        // get jadwal
        $jadwal = $this->getJadwal()[0]['rows'] ?? [];
        $jadwalmulai = $jadwal[1][2] ?? '0000-00-00 00:00:00';
        $jadwalakhir = end($jadwal)[3] ?? '0000-00-00 00:00:00';

        // get pemenang
        $pemenang = $this->getPemenang()[1] ?? null;

        // get peserta
        $peserta = $this->getPeserta() ?? 0;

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
                    $pemenang['rows'][1][3] ?? ''
                )
        ]);
    }

    /**
     * Get Data Jadwal
     */
    public function getJadwal(){
        $cookieJar = new CookieJar();
        $url = $this->tender->lpse->link . '/lelang/'. $this->tender->tender_id . '/jadwal';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);
        return TenderHelper::extractTableValues($response->body());
    }

    /**
     * Get data Pemenang
     */
    public function getPemenang(){
        $cookieJar = new CookieJar();
        $url = $this->tender->lpse->link . '/evaluasi/'.$this->tender->tender_id. '/pemenang';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);
        $pemenangs = TenderHelper::extractTableValues($response->body());
        if(count($pemenangs) >= 1){
            // update penyedia
            foreach ($pemenangs as $key => $pemenang) {
                if($key >= 1){
                    foreach ($pemenang['rows'] as $n => $winner) {
                        if($n >= 1){
                            $pt = Penyedia::updateOrCreate([
                                'nama_perusahaan' => Str::limit($winner[0],255),
                                'alamat' => Str::limit($winner[1],255),
                                'npwp' => $winner[2] ?? '',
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
    public function getPeserta()
    {
        $cookieJar = new CookieJar();
        $url = $this->tender->lpse->link . '/lelang/'.$this->tender->tender_id. '/peserta';
        $response = Http::withOptions([
            'cookies' => $cookieJar,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Referer' => 'https://spse.inaproc.id/',
        ])->timeout(60)->get($url);

        $pesertas = TenderHelper::extractTableValues($response->body());
        // dd($pesertas);
        if(count($pesertas)){
            foreach ($pesertas[0]['rows'] as $key => $peserta) {
                if($key >= 1 and !Str::contains($peserta[1], 'Peserta')) {
                    $hargaPenawaran = $peserta[3] ?? '';
                    $penyedia = Penyedia::updateOrCreate([
                        'nama_perusahaan' => Str::limit($peserta[1],255),
                        'alamat' => '',
                        'npwp' => $peserta[2] ?? '',
                    ]);

                    // masukan ke tabel analisa
                    if($hargaPenawaran !== '')
                        {
                            AnalisaPenyedia::create([
                                'tender_id' => $this->tender->tender_id,
                                'penyedia_id' => $penyedia->id,
                                'harga_penawaran' => TenderHelper::nominal($hargaPenawaran),
                                'persentase' => $this->tender->hps ? ($this->tender->hps - TenderHelper::nominal($hargaPenawaran))/$this->tender->hps : 0
                            ]);
                        }
                }
            }
        }
        return count($pesertas);
    }
}
