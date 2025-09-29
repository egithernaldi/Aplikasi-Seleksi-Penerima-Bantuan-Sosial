<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function bacaSemua()
    {
        // Tandai semua notifikasi yang belum dibaca sebagai dibaca
        auth()->user()->unreadNotifications->markAsRead();

        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
    }

    public function baca($id)
    {
        $notif = auth()->user()->notifications()->findOrFail($id);

        // Tandai sebagai dibaca
        $notif->markAsRead();

        // Redirect ke halaman tujuan
        return redirect($notif->data['url'] ?? '/');
    }
}
