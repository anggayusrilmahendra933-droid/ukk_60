<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sedang_dipinjam' => Borrowing::where('user_id', auth()->id())
                ->where('status', 'borrowed')
                ->count(),
            'total_selesai' => Borrowing::where('user_id', auth()->id())
                ->where('status', 'returned')
                ->count(),
            'terlambat' => Borrowing::where('user_id', auth()->id())
                ->where('status', 'borrowed')
                ->where('due_at', '<', now())
                ->count(),
            'riwayat_peminjaman' => Borrowing::where('user_id', auth()->id())->count(),
        ];

        $pinjamanAktif = Borrowing::where('user_id', auth()->id())
            ->where('status', 'borrowed')
            ->with('book')
            ->get();

        return view('user.dashboard', compact('stats', 'pinjamanAktif'));
    }
}
