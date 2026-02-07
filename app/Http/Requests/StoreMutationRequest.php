<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\NasabahMutation; // Import model NasabahMutation
use Illuminate\Validation\Validator; // Import Validator untuk validasi tambahan

class StoreMutationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       return true; // Izinkan semua user yang sudah login
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nasabah_id' => 'required|exists:nasabahs,id',
            'to_branch_id' => 'required|exists:branches,id',
            'reason' => 'required|string|max:255',
        ];
    }
    //Validasi Tambahan (Anti Spam/Duplikat)
    //Dijalankan setelah validasi rules() di atas lolos.
    
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            // Cek apakah nasabah ini masih punya status 'pending'
            $isPending = NasabahMutation::where('nasabah_id', $this->nasabah_id)
                ->where('status', 'pending')
                ->exists();

            if ($isPending) {
                // Jika ada, tambahkan error manual ke field 'nasabah_id'
                $validator->errors()->add(
                    'nasabah_id', 
                    'Gagal! Siswa ini sedang dalam proses pengajuan mutasi (Status: Menunggu).'
                );
            }
        });
    }
}
