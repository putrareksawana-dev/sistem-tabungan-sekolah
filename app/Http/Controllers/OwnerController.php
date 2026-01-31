<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        // Ambil total uang per bulan, HANYA yang statusnya APPROVED
        $data = Report::where('status', 'approved')
            ->selectRaw('SUM(amount) as total, MONTHNAME(transaction_date) as month')
            ->groupBy('month')
            ->pluck('total', 'month'); // Hasil: ['January' => 500000, 'February' => ...]

        return view('owner.dashboard', ['chartData' => $data]);
    }
}
