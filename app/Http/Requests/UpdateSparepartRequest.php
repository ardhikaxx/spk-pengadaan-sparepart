<?php

namespace App\Http\Requests;

use App\Models\Sparepart;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSparepartRequest extends FormRequest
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
        /** @var Sparepart|null $sparepart */
        $sparepart = $this->route('sparepart');

        return [
            'material_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('spareparts', 'material_number')->ignore($sparepart?->id),
            ],
            'description' => ['required', 'string', 'max:255'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'rop' => ['required', 'integer', 'min:0'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'annual_usage' => ['required', 'integer', 'min:0'],
            'unit_price' => ['required', 'integer', 'min:1'],
            'criticality' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'material_number.required' => 'No. material wajib diisi.',
            'material_number.unique' => 'No. material sudah digunakan oleh sparepart lain.',
            'description.required' => 'Deskripsi material wajib diisi.',
            'current_stock.required' => 'Stok saat ini wajib diisi.',
            'current_stock.min' => 'Stok tidak boleh bernilai negatif.',
            'rop.required' => 'Reorder point (ROP) wajib diisi.',
            'rop.min' => 'ROP tidak boleh bernilai negatif.',
            'lead_time_days.required' => 'Lead time (hari) wajib diisi.',
            'lead_time_days.min' => 'Lead time minimal 1 hari.',
            'annual_usage.required' => 'Riwayat/frekuensi pemakaian wajib diisi.',
            'annual_usage.min' => 'Riwayat pemakaian tidak boleh negatif.',
            'unit_price.required' => 'Harga satuan wajib diisi.',
            'unit_price.min' => 'Harga satuan harus lebih besar dari 0.',
            'criticality.min' => 'Nilai kritikalitas harus antara 1 sampai 5.',
            'criticality.max' => 'Nilai kritikalitas harus antara 1 sampai 5.',
        ];
    }
}
