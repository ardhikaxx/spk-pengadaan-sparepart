<?php

namespace App\Http\Requests;

use App\Enums\CriterionType;
use App\Models\Criterion;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCriteriaAndCriticalityRequest extends FormRequest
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
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.id' => ['required', 'integer', 'exists:criteria,id'],
            'criteria.*.type' => ['required', Rule::enum(CriterionType::class)],
            'criteria.*.weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'criticality' => ['nullable', 'array'],
            'criticality.*' => ['required', 'integer', 'min:1', 'max:5'],
            'calculate_after' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $submittedCriteria = collect($this->input('criteria', []));
                $expectedCount = Criterion::query()->count();

                if ($submittedCriteria->pluck('id')->unique()->count() !== $expectedCount) {
                    $validator->errors()->add('criteria', 'Seluruh kriteria penilaian harus disertakan.');

                    return;
                }

                $totalWeight = (float) $submittedCriteria->sum(fn (array $item): float => (float) ($item['weight'] ?? 0));

                if (abs($totalWeight - 100.0) > 0.01) {
                    $validator->errors()->add(
                        'criteria',
                        sprintf('Total bobot saat ini %.2f%%. Total bobot seluruh kriteria harus tepat 100%%.', $totalWeight),
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'criteria.required' => 'Data kriteria wajib diisi.',
            'criteria.*.type.required' => 'Jenis kriteria (Benefit/Cost) wajib dipilih.',
            'criteria.*.weight.required' => 'Bobot kriteria wajib diisi.',
            'criteria.*.weight.min' => 'Bobot kriteria tidak boleh negatif.',
            'criteria.*.weight.max' => 'Bobot kriteria maksimal 100%.',
            'criticality.*.min' => 'Skor kritikalitas minimal 1.',
            'criticality.*.max' => 'Skor kritikalitas maksimal 5.',
        ];
    }
}
