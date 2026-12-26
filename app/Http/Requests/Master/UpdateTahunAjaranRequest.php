<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahun_mulai' => ['required_without:nama', 'nullable', 'integer', 'min:2020', 'max:2100'],
            'nama' => ['nullable', 'string', 'max:50'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'is_active' => ['nullable', 'boolean'],
            'buka_penerimaan' => ['nullable', 'boolean'],
            'buka_kenaikan' => ['nullable', 'boolean'],
            'buka_kelulusan' => ['nullable', 'boolean'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_mulai.required_without' => 'Tahun Mulai wajib diisi (contoh: 2026).',
            'semester.required' => 'Semester wajib dipilih.',
        ];
    }
}
