<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private $userId = 1;   // USER TEST
    private $botId  = 999; // BOT

    public function index()
    {
        $messages = Message::where(function ($q) {
            $q->where('sender_id', $this->userId)
              ->where('receiver_id', $this->botId);
        })->orWhere(function ($q) {
            $q->where('sender_id', $this->botId)
              ->where('receiver_id', $this->userId);
        })->orderBy('created_at')->get();

        return view('chat.bot', [
            'messages' => $messages,
            'userId' => $this->userId,
            'botId' => $this->botId
        ]);
    }

    public function send(Request $request)
    {
        // SIMPAN PESAN USER
        Message::create([
            'sender_id' => $this->userId,
            'receiver_id' => $this->botId,
            'message' => $request->message
        ]);

        // AUTO BALAS BOT
        Message::create([
            'sender_id' => $this->botId,
            'receiver_id' => $this->userId,
            'message' => $this->botReply($request->message)
        ]);

        return response()->json(['success' => true]);
    }

    public function fetch()
    {
        return Message::where(function ($q) {
            $q->where('sender_id', $this->userId)
              ->where('receiver_id', $this->botId);
        })->orWhere(function ($q) {
            $q->where('sender_id', $this->botId)
              ->where('receiver_id', $this->userId);
        })->orderBy('created_at')->get();
    }

   private function botReply($text)
{
    $text = strtolower($text);

    if (str_contains($text, 'apa itu ecocash')) {
        return "Ecocash adalah aplikasi inovatif untuk membantu masyarakat mengelola sampah secara efisien dan berkelanjutan 🌱";
    }

    if (str_contains($text, 'panduan aplikasi')) {
        return "Panduan penggunaan:\n1️⃣ Pilah sampah\n2️⃣ Setor ke bank sampah\n3️⃣ Dapatkan poin\n4️⃣ Tukar reward ♻️";
    }

    if (str_contains($text, 'sampah daur ulang')) {
        return "Jenis sampah daur ulang:\n• Plastik\n• Kertas\n• Logam\n• Kaca";
    }

    if (str_contains($text, 'cara lapor masalah')) {
        return "Kamu bisa melaporkan masalah melalui menu bantuan atau hubungi admin Ecocash 📩";
    }

    return "Silakan pilih menu di bawah atau ketik pertanyaanmu 😊";
}

}
