<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // Fungsi ini akan dijalankan SETELAH validasi data (required, numeric, dll) lolos
  /*  public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $currentHour = (int) now()->format('H'); // Ambil jam sekarang sebagai Angka (Integer)
            if ($currentHour < 8 || $currentHour >= 17) { // Cek pembatasan jam kerja
                $validator->errors()->add('custom_error', 'Input hanya jam 08:00 - 17:00 WIB, terima kasih!'); // Tambah error kustom
            }
        });
    }
        */ 
    public function authorize(): bool
    {
        return true; // Semua user yang login boleh mengirim laporan
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */

    // Atur aturan validasi untuk input laporan
    public function rules(): array
    {
        return [
            'nasabah_id' => 'required|exists:nasabahs,id',
            'amount' => 'required|numeric|min:1000', // Minimal 1000
            'description' => 'required|string|max:255', // Maksimal 255 karakter
            'proof_image' => 'required|image|mimes:png,jpg,jpeg|max:8048', // Maksimal 8MB
        ];
    }
}
