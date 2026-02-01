<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Models\Nasabah;
use Illuminate\Support\Facades\Auth;

class TuController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); // Ambil ID user yang sedang login

        // Ambil data laporan milik user yang sedang login
        $reports = Report::where('user_id', Auth::id())
            ->latest()
            ->get();

        $nasabahs = Nasabah::where('branch_id', Auth::user()->branch_id)->get(); // Ambil nasabah di cabang user

        // A. Total Hari Ini
        $dailyTotal = Report::where('user_id', $userId)
            ->whereDate('transaction_date', now()) // Cek tanggal hari ini
            ->sum('amount'); // Jumlahkan uangnya

        // B. Total Minggu Ini (Senin - Minggu)
        $weeklyTotal = Report::where('user_id', $userId)
            ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('amount');

        // C. Total Bulan Ini
        $monthlyTotal = Report::where('user_id', $userId)
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        return view('tu.dashboard', compact(
            'reports',
            'nasabahs',
            'dailyTotal',
            'weeklyTotal',
            'monthlyTotal'
        )); // Kirim data ke view
    }

    public function store(StoreReportRequest $request)
    {
        // 1. Simpan file bukti transaksi ke storage/app/public/proofs
        $path = $request->file('proof_image')->store('proofs', 'public');

        // 2. Ambil data user yang login
        /** @var \App\Models\User $user */
        $user = Auth::user(); //2. Ambil data user yang login

        // 3. Simpan data laporan ke database
        Report::create([
            'user_id' => $user->id, // ID user yang login
            'branch_id' => $user->branch_id, // ID cabang user
            'nasabah_id' => $request->nasabah_id, // ID nasabah
            'amount' => $request->amount,  // Jumlah uang
            'description' => $request->description, // Keterangan
            'proof_image' => $path, // Alamat file gambar
            'transaction_date' => now(), // Waktu sekarang
            'status' => 'pending' // Status awal pending
        ]);

        return back()->with('success', 'Laporan berhasil dikirim!');
    }
}
