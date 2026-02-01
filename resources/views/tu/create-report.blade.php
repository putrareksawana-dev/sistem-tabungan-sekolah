<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Setoran Tunai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Tombol Kembali --}}
            <div class="mb-4">
                <a href="{{ route('tu.dashboard') }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            {{-- Alert Sukses --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-green-500 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                    💰 Terima Uang Tabungan
                </h3>

                <form action="{{ route('tu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    {{-- Pilih Siswa --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pilih Nasabah</label>
                        <select name="nasabah_id" class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" required>
                            <option value="">-- Cari Nama Siswa --</option>
                            @foreach($nasabahs as $nasabah)
                                <option value="{{ $nasabah->id }}">{{ $nasabah->name }} - (Rek: {{ $nasabah->account_number }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nominal --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Jumlah Setoran (Rp)</label>
                        <input type="number" name="amount" class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" placeholder="Contoh: 50000" required>
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Keterangan</label>
                        <input type="text" name="description" class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" placeholder="Tabungan Harian / Mingguan" required>
                    </div>

                    {{-- Bukti Foto --}}
                    <div class="p-4 bg-gray-50 border border-dashed border-gray-400 rounded-md">
                        <label class="block font-bold text-sm text-gray-800 mb-2">📸 Upload Bukti Setoran</label>
                        <input type="file" name="proof_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="flex items-center justify-end pt-4">
                        <button type="submit" class=" bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow transition">
                            SIMPAN SETORAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>