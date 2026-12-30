<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\BroadcastModel;
use App\Models\Outbox;
use App\Models\User;
use App\Notifications\UserNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;

class BroadcastController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.broadcast.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(BroadcastModel $broadcastModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BroadcastModel $broadcastModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BroadcastModel $broadcastModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BroadcastModel $broadcastModel)
    {
        //
    }

    /**
     * Display the member broadcast view.
     */
    public function member()
    {
        return view('admin.broadcast.member');
    }

    /**
     * Display the email broadcast view.
     */
    public function email()
    {
        $member = User::whereIn('group_id', [3,4,5,6,7])->count();
        $nonmember = User::whereIn('group_id', [2])->count();
        $semua = User::count();
        $users = User::whereNotNull('telegram')->get();
        return view('admin.broadcast.email', compact('member', 'nonmember', 'semua', 'users'));
    }

    /**
     * Display the WhatsApp broadcast view.
     */
    public function whatsapp()
    {
        $member = User::whereIn('group_id', [3,4,5,6,7])->count();
        $nonmember = User::whereIn('group_id', [2])->count();
        $semua = User::count();
        $users = User::whereNotNull('whatsapp')->get();
        return view('admin.broadcast.whatsapp', compact('member', 'nonmember', 'semua', 'users'));
    }

    /**
     * Display the Telegram broadcast view.
     */
    public function telegram()
    {
        $member = User::whereIn('group_id', [3,4,5,6,7])->count();
        $nonmember = User::whereIn('group_id', [2])->count();
        $semua = User::count();
        $users = User::whereNotNull('telegram')->get();
        return view('admin.broadcast.telegram', compact('member', 'nonmember', 'semua', 'users'));
    }

    /**
     * Display the Telegram broadcast view.
     */
    public function notification()
    {
        $member = User::whereIn('group_id', [3,4,5,6,7])->count();
        $nonmember = User::whereIn('group_id', [2])->count();
        $semua = User::count();
        $users = User::whereNotNull('telegram')->get();
        return view('admin.broadcast.notification', compact('member', 'nonmember', 'semua', 'users'));
    }

    /**
     * Send a message through the Telegram channel.
     */
    public function sendOutboxTelegram(User $user, string $message)
    {
        $message = Str::replace('{name}', $user->name, $message);
        $message = Str::replace('{masaberlaku}', Carbon::parse($user->masa_berlaku)->format('d M Y'), $message);
        // Remove opening p tags and span tags.
        $message = preg_replace('/<p\b[^>]*>/i', '', $message);
        $message = preg_replace('/<\/p\s*>/i', '\n', $message);
        $message = preg_replace('/<span[^>]*>(.*?)<\/span>/is', '$1', $message);
        $message = preg_replace('/<br\s*\/?>/i', "\n", $message);
        $message = preg_replace('/\s+/', ' ', $message);
        $message = trim($message);
        $outbox = Outbox::create([
            'status' => false,
            'recipient' => $user->telegram,
            'message' => $message,
            'channel' => 'telegram',
        ]);

        if (request()->hasFile('image') && request()->file('image')->isValid()) {
            $outbox->addMedia(request()->file('image'))->toMediaCollection('image');
        }
    }

    /**
     * Send a single Telegram message to a user.
     */
    public function telegramsingle(Request $request)
    {
        $users = User::whereIn('id', [$request->user_id])->get();

        $this->sendMessageTelegram($request, $users, 'Pesan telegram berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast Telegram messages to members.
     */
    public function telegrammember(Request $request)
    {
        $users = User::whereIn('group_id', [3,4,5,6,7])->whereNotNull('telegram')->get();
        //

        $this->sendMessageTelegram($request, $users, 'Broadcast telegram member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast Telegram messages to non-members.
     */
    public function telegramnonmember(Request $request)
    {
        $users = User::whereIn('group_id', [2])->whereNotNull('telegram')->get();
        //

        $this->sendMessageTelegram($request, $users, 'Broadcast telegram non-member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast Telegram messages to all users.
     */
    public function telegramsemua(Request $request)
    {
        $users = User::whereNotNull('telegram')->get();

        $this->sendMessageTelegram($request, $users, 'Broadcast telegram semua pengguna berhasil dikirim ke outbox');

        return redirect()->back();
    }


    /**
     * Send Telegram messages to a collection of users.
     */
    public function sendMessageTelegram(Request $request, Collection $users,string $toastmessage)
    {
        $request->validate([
            'message' => 'required|string',
        ]);
        
        foreach ($users as $key => $user) {
            $this->sendOutboxTelegram($user, $request->message);
        }

        Alert::toast($toastmessage)->success()->flash();

    }

    /**
     * Send a single WhatsApp message to a user.
     */
    public function whatsappsingle(Request $request)
    {
        $users = User::whereIn('id', [$request->user_id])->get();

        $this->sendMessageWhatsapp($request, $users, 'Pesan whatsapp berhasil dikirim ke outbox');

        return redirect()->back();
    }
    
    /**
     * Send broadcast WhatsApp messages to members.
     */
    public function whatsappmember(Request $request)
    {
        $users = User::whereIn('group_id', [3,4,5,6,7])->whereNotNull('whatsapp')->get();
        //

        $this->sendMessageWhatsapp($request, $users, 'Broadcast Whatsapp member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast WhatsApp messages to non-members.
     */
    public function whatsappnonmember(Request $request)
    {

        $users = User::whereIn('group_id', [2])->whereNotNull('whatsapp')->get();
        //

        $this->sendMessageWhatsapp($request, $users, 'Broadcast Whatsapp non-member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast WhatsApp messages to all users.
     */
    public function whatsappsemua(Request $request)
    {
        $users = User::whereNotNull('whatsapp')->get();

        $this->sendMessageWhatsapp($request, $users, 'Broadcast Whatsapp semua pengguna berhasil dikirim ke outbox');

        return redirect()->back();
    }


    /**
     * Send a WhatsApp message to the user's outbox.
     */
    public function sendOutboxWhatsApp(User $user, string $message)
    {
        $message = Str::replace('{name}', $user->name, $message);
        $message = Str::replace('{masaberlaku}', Carbon::parse($user->masa_berlaku)->format('d M Y'), $message);
        Outbox::create([
            'status' => false,
            'recipient' => $user->whatsapp,
            'message' => $message,
            'channel' => 'whatsapp',
        ]);
    }

    /**
     * Send WhatsApp messages to a collection of users.
     */
    public function sendMessageWhatsapp(Request $request, Collection $users,string $toastmessage)
    {
        $request->validate([
            'message' => 'required|string',
        ]);
        
        foreach ($users as $key => $user) {
            $this->sendOutboxWhatsapp($user, $request->message);
        }

        Alert::toast($toastmessage)->success()->flash();

    }

    /**
     * Send a single email message to a user.
     */
    public function emailsingle(Request $request)
    {
        $users = User::whereIn('id', [$request->user_id])->get();

        $this->sendMessageEmail($request, $users, 'Pesan email berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast email to members.
     */
    public function emailmember(Request $request)
    {
        $users = User::whereIn('group_id', [3,4,5,6,7])->whereNotNull('email')->get();
        //

        $this->sendMessageEmail($request, $users, 'Broadcast email member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast email to non-members.
     */
    public function emailnonmember(Request $request)
    {
        $users = User::whereIn('group_id', [2])->whereNotNull('email')->get();
        //

        $this->sendMessageEmail($request, $users, 'Broadcast email non-member berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send broadcast email to all users.
     */
    public function emailsemua(Request $request)
    {
        $users = User::whereNotNull('email')->get();

        $this->sendMessageEmail($request, $users, 'Broadcast email semua pengguna berhasil dikirim ke outbox');

        return redirect()->back();
    }

    /**
     * Send a single email message to a user.
     */
    public function notifsingle(Request $request)
    {
        $users = User::whereIn('id', [$request->user_id])->get();

        $this->sendMessageNotification($request, $users, 'Pesan notif berhasil dikirim');

        return redirect()->back();
    }

    /**
     * Send broadcast notif to members.
     */
    public function notifmember(Request $request)
    {
        $users = User::whereIn('group_id', [3,4,5,6,7])->whereNotNull('notif')->get();
        //

        $this->sendMessageNotification($request, $users, 'Pesan notif berhasil dikirim');

        return redirect()->back();
    }

    /**
     * Send broadcast email to non-members.
     */
    public function notifnonmember(Request $request)
    {
        $users = User::whereIn('group_id', [2])->whereNotNull('notif')->get();
        //

        $this->sendMessageNotification($request, $users, 'Pesan notif berhasil dikirim');

        return redirect()->back();
    }

    /**
     * Send broadcast email to all users.
     */
    public function notifsemua(Request $request)
    {
        $users = User::all();

        $this->sendMessageNotification($request, $users, 'Pesan notif berhasil dikirim');

        return redirect()->back();
    }


    /**
     * Send Telegram messages to a collection of users.
     */
    public function sendMessageNotification(Request $request, Collection $users,string $toastmessage)
    {
        $request->validate([
            'message' => 'required|string',
        ]);
        foreach ($users as $key => $user) {
            $message = $request->message;
            $message = Str::replace('{name}', $user->name, $message);
            $message = Str::replace('{masaberlaku}', $user->masa_berlaku, $message);
            $user->notify(new UserNotification($message));
        }

        Alert::toast($toastmessage)->success()->flash();

    }
    
    /**
     * Send email messages to a collection of users.
     */
    public function sendMessageEmail(Request $request, Collection $users,string $toastmessage)
    {
        $request->validate([
            'message' => 'required|string',
        ]);
        
        foreach ($users as $key => $user) {
            $this->sendOutboxEmail($user, $request->message);
        }

        Alert::toast($toastmessage)->success()->flash();

    }

    /**
     * Send an email message to the  outbox.
     */
    public function sendOutboxEmail(User $user, string $message)
    {
        $message = Str::replace('{name}', $user->name, $message);
        $message = Str::replace('{masaberlaku}', Carbon::parse($user->masa_berlaku)->format('d M Y'), $message);
        // Remove opening p tags and span tags.

        $outbox = Outbox::create([
            'status' => false,
            'recipient' => $user->email,
            'message' => $message,
            'channel' => 'email',
        ]);

        if (request()->hasFile('image') && request()->file('image')->isValid()) {
            $outbox->addMedia(request()->file('image'))->toMediaCollection('image');
        }
    }
    
}
