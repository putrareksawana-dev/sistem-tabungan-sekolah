<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulir Penarikan Tunai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('tu.dashboard') }}" class="text-gray-600 hover:text-gray-900 font-bold">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            {{-- Alert Sukses --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-red-500 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">💸 Tarik Saldo Siswa</h3>

                {{-- FORMULIR (Wajib enctype multipart buat upload) --}}
                <form action="{{ route('tu.withdrawal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pilih Nasabah</label>
                        <select name="nasabah_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" required>
                            <option value="">-- Cari Siswa --</option>
                            @foreach($nasabahs as $nasabah)
                                <option value="{{ $nasabah->id }}">
                                    {{ $nasabah->name }} (Saldo: Rp {{ number_format($nasabah->balance) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Jumlah Penarikan (Rp)</label>
                        <input type="number" name="amount" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="0" required>
                        @error('amount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Keperluan</label>
                        <input type="text" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="Contoh: Uang Saku, Beli Buku" required>
                    </div>

                    {{-- Upload Bukti --}}
                    <div class="p-4 border border-dashed border-gray-400 bg-gray-50 rounded-md">
                        <label class="block font-bold text-sm text-gray-800 mb-2">📸 Upload Bukti Surat (Wajib TTD Wali Murid)</label>
                        <input type="file" name="proof_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100" required>
                        @error('proof_image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end pt-4">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded shadow">
                            PROSES PENARIKAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>