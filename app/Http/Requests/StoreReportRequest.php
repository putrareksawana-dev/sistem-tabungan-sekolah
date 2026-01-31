<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */

    // Atur aturan validasi untuk input laporan
    public function rules(): array {
    return [
        'amount' => 'required|numeric|min:1000', // Minimal 1000
        'description' => 'required|string|max:255', // Maksimal 255 karakter
        'proof_image' => 'required|image|max:2048', // Max 2MB
    ];
}
}
