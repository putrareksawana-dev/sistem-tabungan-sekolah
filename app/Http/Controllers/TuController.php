<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class TuController extends Controller
{
    public function index()
    {
        // Ambil data laporan milik user yang sedang login
        $reports = Report::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('tu.dashboard', compact('reports')); // Kirim data ke view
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
            'amount' => $request->amount,  // Jumlah uang
            'description' => $request->description, // Keterangan
            'proof_image' => $path, // Alamat file gambar
            'transaction_date' => now(), // Waktu sekarang
            'status' => 'pending' // Status awal pending
        ]);

        return back()->with('success', 'Laporan berhasil dikirim!');
    }
}
