<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TamuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
            'instansi' => ['required', 'string', 'max:150'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'bertemu_dengan' => ['required', 'string', 'max:100'],
            'tanggal_kunjungan' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama tamu',
            'email' => 'email',
            'telepon' => 'nomor telepon',
            'instansi' => 'instansi',
            'keperluan' => 'keperluan',
            'bertemu_dengan' => 'orang yang ditemui',
            'tanggal_kunjungan' => 'tanggal kunjungan',
            'catatan' => 'catatan',
        ];
    }
}
