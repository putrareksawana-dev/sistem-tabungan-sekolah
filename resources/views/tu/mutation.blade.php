<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulir Mutasi Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4">
                <a href="{{ route('tu.dashboard') }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 border-b pb-2">📝 Pengajuan Pindah Cabang</h3>

                <form action="{{ route('tu.mutation.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pilih Siswa</label>
                        <select name="nasabah_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">-- Cari Nama Siswa --</option>
                            @foreach($nasabahs as $nasabah)
                                <option value="{{ $nasabah->id }}">
                                    {{ $nasabah->name }} - (Rek: {{ $nasabah->account_number }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">*Hanya siswa di cabang ini yang muncul.</p>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pindah ke Cabang Mana?</label>
                        <select name="to_branch_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Cabang Tujuan --</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">
                                    🏢 {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Alasan Kepindahan</label>
                        <textarea name="reason" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Contoh: Orang tua pindah tugas dinas ke luar kota..." required></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
                            Kirim Pengajuan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>