<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\StoreMutationRequest;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Report;
use App\Models\Nasabah;
use App\Models\NasabahMutation;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\HttpCache\Store;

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
        $branches = Branch::where('id', '!=', Auth::user()->branch_id)->get(); // Ambil cabang selain cabang user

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

        // Ambil data pengajuan mutasi nasabah yang dibuat oleh user ini
        $mutations = NasabahMutation::where('requested_by', $userId)
            ->with(['nasabah', 'toBranch'])
            ->latest()
            ->get();

        return view('tu.dashboard', compact(
            'reports',
            'nasabahs',
            'dailyTotal',
            'weeklyTotal',
            'monthlyTotal',
            'mutations',
            'branches'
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

    public function createMutation()
    {
        // Ambil nasabah di cabang sendiri
        $nasabahs = Nasabah::where('branch_id', Auth::user()->branch_id)->get();

        // Ambil daftar cabang TUJUAN (Selain cabang sendiri)
        $branches = Branch::where('id', '!=', Auth::user()->branch_id)->get();

        return view('tu.mutation', compact('nasabahs', 'branches'));
    }

    // 2. Simpan Pengajuan (Surat Request)
    public function storeMutation(StoreMutationRequest $request)
    {
        // 1. Ambil data nasabah
        $nasabah = Nasabah::findOrFail($request->nasabah_id);

        // 2. Simpan (Tanpa mikirin validasi lagi, karena sudah dicek di StoreMutationRequest)
        NasabahMutation::create([
            'nasabah_id' => $nasabah->id,
            'from_branch_id' => $nasabah->branch_id,
            'to_branch_id' => $request->to_branch_id,
            'requested_by' => Auth::id(),
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan pindah berhasil dikirim! Menunggu persetujuan Auditor.');
    }
}
