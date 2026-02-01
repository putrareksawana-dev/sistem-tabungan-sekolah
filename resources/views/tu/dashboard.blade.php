<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Tata Usaha
        </h2>
    </x-slot>

    <div class="py-12">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        {{-- GRID MENU UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500 hover:shadow-md transition">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-gray-700">Setor Tunai</h4>
                            <p class="text-gray-500 text-xs">Input tabungan masuk.</p>
                        </div>
                    </div>
                    <a href="{{ route('tu.report.create') }}" class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-md font-bold hover:bg-green-700 transition">
                        + Input Setoran
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500 hover:shadow-md transition">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-gray-700">Mutasi Siswa</h4>
                            <p class="text-gray-500 text-xs">Pindah cabang sekolah.</p>
                        </div>
                    </div>
                    <a href="{{ route('tu.mutation.create') }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-md font-bold hover:bg-blue-700 transition">
                        🔁 Ajukan Mutasi
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500 hover:shadow-md transition">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-full bg-red-100 text-red-600">
                            {{-- Ikon Uang Keluar --}}
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-gray-700">Penarikan Tunai</h4>
                            <p class="text-gray-500 text-xs">Ambil saldo tabungan.</p>
                        </div>
                    </div>
                    <a href="{{ route('tu.withdrawal.create') }}" class="block w-full text-center px-4 py-2 bg-red-600 text-white rounded-md font-bold hover:bg-red-700 transition">
                        💸 Input Penarikan
                    </a>
                </div>

            </div>
            {{-- END GRID MENU --}}    


            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 mt-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm font-medium">Total Hari Ini</div>
                        <div class="mt-2 text-2xl font-bold text-gray-900">
                            Rp {{ number_format($dailyTotal) }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('d F Y') }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm font-medium">Total Minggu Ini</div>
                        <div class="mt-2 text-2xl font-bold text-gray-900">
                            Rp {{ number_format($weeklyTotal) }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1">Senin - Minggu</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm font-medium">Total Bulan Ini</div>
                        <div class="mt-2 text-2xl font-bold text-gray-900">
                            Rp {{ number_format($monthlyTotal) }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('F Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                <h3 class="text-lg font-bold mb-4 text-gray-900 border-b pb-2">🕒 Riwayat Laporan Saya</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Rekening</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $report)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $report->nasabah->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $report->nasabah->account_number}}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $report->transaction_date->translatedFormat('l, d-m-Y , H:i') }} WIB</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">Rp {{ number_format($report->amount) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $report->status == 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ asset('storage/' . $report->proof_image) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 underline">Lihat Foto</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">Belum ada data laporan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-lg font-bold text-gray-900">🔄 Riwayat Pengajuan Mutasi</h3>

                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan Cabang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($mutations as $mutation)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mutation->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $mutation->nasabah->name }}
                                    <div class="text-xs text-gray-400">Rek: {{ $mutation->nasabah->account_number }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mutation->toBranch->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($mutation->status == 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        ⏳ Menunggu
                                    </span>
                                    @elseif($mutation->status == 'approved')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        ✅ Disetujui
                                    </span>
                                    @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        ❌ Ditolak
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                                    Belum ada pengajuan mutasi siswa.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'Oke Siap!',
            confirmButtonColor: '#3085d6',
        });
    </script>
    @endif
    @if($errors->any())
    <script>
        Swal.fire({
            title: 'Gagal!',
            text: "{{ $errors->first() }}",
            icon: 'error',
            confirmButtonText: 'Oke',
            confirmButtonColor: '#d33',
        });
    </script>
    @endif
</x-app-layout>