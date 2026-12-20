<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUsageLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-procurement') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'usage_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sparepart_id.required' => 'Sparepart wajib dipilih.',
            'sparepart_id.exists' => 'Data sparepart tidak ditemukan.',
            'usage_date.required' => 'Tanggal pemakaian wajib diisi.',
            'usage_date.date' => 'Format tanggal pemakaian tidak valid.',
            'quantity.required' => 'Jumlah terpakai wajib diisi.',
            'quantity.min' => 'Jumlah terpakai minimal 1 unit.',
        ];
    }
}
