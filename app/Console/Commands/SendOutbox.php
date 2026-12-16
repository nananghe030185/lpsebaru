<?php

namespace App\Console\Commands;

use App\Helpers\AppHelper;
use App\Models\Inbox;
use App\Models\Outbox;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Client;
use TelegramBot\Api\Exception;
use TelegramBot\Api\Types\Update;
use Illuminate\Support\Str;

#[Signature('app:send-outbox')]
#[Description('Command description')]
class SendOutbox extends Command
{
    protected BotApi $botTele;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->initBot();
        $this->terima();
        $this->kirim();
    }

    /**
     * Initialize the Telegram bot.
     */
    public function initBot()
    {
        $this->botTele = new BotApi(AppHelper::getTokenTelegram());
    }

    public function terima()
    {
        try{
            $updates = $this->botTele->getUpdates();

            foreach ($updates as $update) {
                $message = $update->getMessage()->getText();
                $chat_id = $update->getMessage()->getFrom()->getId();
                if($message == '/start'){
                    // langsung kirim pesan di outbox
                    Outbox::create([
                        'status' => 0, // artinya pesan belum terkirim
                        'recipient' => $chat_id,
                        'message' => 'Selamat datang! Terima kasih telah memulai percakapan dengan bot LPSE Indonesia. Kami siap membantu Anda. 
Silakan ketikkan sesuai menu yang tersedia atau gunakan perintah /help untuk melihat daftar perintah yang dapat Anda gunakan.',
                        'channel' => 'telegram'
                    ]);
                }elseif($message == '/help'){
                    // langsung kirim pesan di outbox
                    Outbox::create([
                        'status' => 0, // artinya pesan belum terkirim
                        'recipient' => $chat_id,
                        'message' => 'Berikut adalah beberapa perintah yang dapat Anda gunakan:
1. /start - Memulai percakapan dengan bot.
2. /help - Menampilkan daftar perintah yang tersedia.
3. /token - Mendapatkan token unik Anda untuk mengakses layanan bot.
4. /masaberlaku - Menampilkan informasi tentang masa berlaku keanggotaan Anda.',
                        'channel' => 'telegram'
                    ]);
                }elseif($message == '/token'){
                    //langsung kirim pesan di outbox
                    Outbox::create([
                        'status' => 0, // artinya pesan belum terkirim
                        'recipient' => $chat_id,
                        'message' => 'Token Anda adalah: ' . $chat_id,
                        'channel' => 'telegram'
                    ]);
                }else{
                    // diproses di inbox jika membutuhkan auto respon
                    Inbox::create([
                        'sender' => $chat_id,
                        'message' => $message,
                        'channel' => 'telegram',
                        'status' => false, // artinya pesan belum diproses
                    ]);
                }
            }
            // update incoming message as read to avoid processing the same message again
            count($updates) > 0 ? $this->botTele->getUpdates(['offset' => $updates[array_key_last($updates)]->getUpdateId() + 1]) : null;

        } catch(Exception $e){
            $e->getMessage();
        }
    }

    public function kirim()
    {
        // kirim pesan chanel telegram
        $outboxTele = Outbox::where('channel','telegram')->where('status', 0)->whereNotNull('recipient')->first();

        if(!$outboxTele) {
            return;
        }
        $outboxTele->message = preg_replace('/<span[^>]*>.*?<\/span>/is', '', $outboxTele->message);

        $image = $outboxTele->getFirstMedia('image');
        if ($image) {
            $this->botTele->sendPhoto($outboxTele->recipient, $image->getUrl());
        }
        // $this->botTele->sendContact($outboxTele->recipient, '08123456789', 'LPSE Indonesia');
        // $this->botTele->sendLocation($outboxTele->recipient, -6.1753924, 106.8271528);
        // $this->botTele->sendChatAction($outboxTele->recipient, 'typing');
        $this->botTele->sendMessage($outboxTele->recipient, Str::replace("\\n", PHP_EOL, $outboxTele->message), 'HTML');
        $outboxTele->status = 1;
        $outboxTele->save();
    }
}
