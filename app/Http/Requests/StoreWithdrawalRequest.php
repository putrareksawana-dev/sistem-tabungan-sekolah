<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Nasabah;
use Illuminate\Validation\Validator;

class StoreWithdrawalRequest extends FormRequest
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
            'amount' => 'required|numeric|min:1000',
            'description' => 'required|string|max:255',
            // Wajib Upload Gambar (Max 2MB)
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $nasabah = Nasabah::find($this->nasabah_id);

            if ($nasabah) {
                // Ambil sisa saldo saat ini
                $saldo = $nasabah->balance;

                // Jika mau narik lebih besar dari saldo -> TOLAK
                if ($this->amount > $saldo) {
                    $validator->errors()->add(
                        'amount',
                        'Saldo tidak cukup! Sisa saldo: Rp ' . number_format($saldo)
                    );
                }
            }
        });
    }
}
