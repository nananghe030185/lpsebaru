<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use App\Helpers\TableHelper;
use App\Models\NotificationTender;
use App\Models\NotificationLelang;
use App\Models\Outbox;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:tender-lelang-notif')]
#[Description('Perintah untuk mengenerate 5 pesan tender dan lelang untuk dikirim di outbox')]
class TenderLelangNotif extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // ================= Tender LPSE Notif ===========
        $this->tenderNotif();
        // ================= Tender LPSE Notif ===========
        $this->lelangNotif();
    }

    public function tenderNotif()
    {
        // dapatkan user iD unik
        NotificationTender::select('user_id')
            ->distinct()
            ->chunck(100, function($users){
                foreach($users as $i => $user){
                    $user = User::find($user->user_id);
                    $notifTeles = NotificationTender::where('status', 'unread')->where('channel', 'telegram')->where('user_id', $user->id)->take(5)->get();
                    while(count($notifTeles) > 0){
                        $message = "Berikut adalah data LPSE yang tayang pada hari ini " . now()->format('d/m/Y') . ':

        ';
                            foreach($notifTeles as $j => $notifTele){
                                preg_match_all('/<li[^>]*>(.*?)<\/li>/si', $notifTele->tender->detail->lokasi_pekerjaan, $matches);
                                $lokasi = array_map('trim', $matches[1]);

$message .= $j+1 . '. ' . Helpers::link(url('/r/tender\/') . $notifTele->tender->slug, $notifTele->tender->nama_paket) .'
Kode Tender   :  ' . $notifTele->tender->tender_id.'
HPS                  :  '. TableHelper::nominal_simple($notifTele->tender->hps) . '
Nama LPSE    :  ' . Helpers::link($notifTele->tender->lpse->link, $notifTele->tender->lpse->nama_lpse) . '
Tahap Tender :  ' . $notifTele->tender->tahap_tender . '
Uraian Singkat Pekerjaan : ' . Helpers::link(basename(parse_url($notifTele->tender->lpse->link,PHP_URL_PATH)).'/dl/' . $notifTele->tender->detail->uraian_singkat_pekerjaan ,"Klik Disini") .'
Satuan Kerja  : ' . $notifTele->tender->detail->satuan_kerja . '
Jenis Kontrak  : '. $notifTele->tender->detail->jenis_kontrak .'
Lokasi Pekerjaan : '. Str::of($lokasi)->implode(',', $lokasi) .'
Jadwal         : '. Carbon::parse($notifTele->tender->detail->mulai)->format('d M Y') . ' - ' . Carbon::parse($notifTele->tender->detail->sampai)->format('d M Y') .'
Peserta        : ' . $notifTele->tender->detail->peserta_tender .'


';

                                $notifTele->delete();
                            }
                            $message .= 'Salam
        ' . Helpers::link(url('/'), 'LPSE Indonesia');
                            // masukan ke outbox untuk dikiirm
                            Outbox::create([
                                'recipient' => $user->telegram,
                                'message' => $message,
                                'channel' => 'telegram',
                                'status' => 0
                            ]);
                        $notifTeles = NotificationTender::where('status', 'unread')->where('channel', 'telegram')->where('user_id', $user->id)->take(5)->get();
                    }
                }
            });
        
        
    }

    public function lelangNotif()
    {
        // dapatkan user iD unik
        NotificationLelang::select('user_id')
            ->distinct()
            ->chunk(100, function($users){
                 foreach($users as $i => $user){
            
                    $user = User::find($user->user_id);

                    $notifTeles = NotificationLelang::where('status', 'unread')->where('channel', 'telegram')->where('user_id', $user->id)->take(5)->get();

                    while(count($notifTeles) > 0)
                        {
                            $message = "Berikut adalah data lelang SIRUP yang tayang pada " . now()->format('d/m/Y') . ':

        ';
                            foreach($notifTeles as $j => $notifTele){
                                $message .= $j+1 . '. ' . Helpers::link(url('/r/lelang\/') . $notifTele->lelang->slug, $notifTele->lelang->nama_paket) .'
Kode RUP               : ' . $notifTele->lelang->kode_rup.'
Pagu                       : '. TableHelper::nominal_simple($notifTele->lelang->pagu). '
Nama KLPDI         : ' . $notifTele->lelang->klpdi . '
Jenis Pengadaan : '. $notifTele->lelang->jenis_pengadaan .'
Metode                  : '. $notifTele->lelang->metode .'
Lokasi                    : '. $notifTele->lelang->lokasi .'

        ';

                                $notifTele->delete();
                            }

                            $message .= 'Salam
        ' . Helpers::link(url('/'),'LPSE Indonesia');
                            // masukan ke outbox untuk dikiirm
                            Outbox::create([
                                'recipient' => $user->telegram,
                                'message' => $message,
                                'channel' => 'telegram',
                                'status' => 0
                            ]);
                        $notifTeles = NotificationLelang::where('status', 'unread')->where('channel', 'telegram')->where('user_id', $user->id)->take(5)->get();
                    }
                }
            }
        );
    }
}
