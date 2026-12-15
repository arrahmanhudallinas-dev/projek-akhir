<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    // Menampilkan seluruh pesan pengunjung
    public function index()
    {
        $messages = ContactMessage::latest()
            ->paginate(10);

        return view('admin.contact-messages', compact('messages'));
    }

    // Mengubah status pesan menjadi sudah dibaca
    public function markAsRead(ContactMessage $message)
    {
        $message->update([
            'is_read' => true,
        ]);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('message_status', 'Pesan berhasil ditandai sudah dibaca.');
    }
}
