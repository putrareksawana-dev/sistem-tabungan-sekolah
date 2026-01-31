<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user(); // Ambil data user yang login
        // Tentukan route berdasarkan role user
        $route = match ($user->role) {
            'tu'      => 'tu.dashboard', // Route untuk tu
            'auditor' => 'auditor.dashboard', // Route untuk auditor
            'owner'   => 'owner.dashboard', // Route untuk owner
            default   => null, // Jika role tidak dikenali
        };

        if (!$route) abort(403); // Jika tidak ada route, tampilkan 403 Forbidden
        return redirect()->route($route); // Redirect ke route yang sesuai
    }
}
