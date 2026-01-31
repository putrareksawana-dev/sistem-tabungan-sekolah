<?php

namespace App\Http\Controllers;
use App\Models\Report; // Pastikan kita mengimpor Model Report
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kita mengimpor Facade PDF
use Illuminate\Http\Request;

class AuditorController extends Controller
{
   public function index() {
    // Ambil laporan terbaru + data cabang & usernya
    $reports = Report::with(['branch', 'user'])->latest()->get();
    return view('auditor.dashboard', compact('reports'));
}

public function approve($id) {
    // Cari laporan by ID, ubah status jadi approved
    Report::findOrFail($id)->update(['status' => 'approved']);
    return back(); // Kembali ke halaman sebelumnya
}

public function downloadPdf() {
    $reports = Report::all(); // Ambil data
    $pdf = Pdf::loadView('pdf_template', compact('reports')); // Load view khusus PDF
    return $pdf->download('laporan.pdf'); // Download
}
}