<?php

namespace App\Http\Requests\Admin;

use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::in([
                    Achievement::TYPE_INDIVIDUAL,
                    Achievement::TYPE_TEAM,
                ]),
            ],

            'athlete_id' => [
                'nullable',
                'integer',
                'required_if:type,' . Achievement::TYPE_INDIVIDUAL,
                'prohibited_if:type,' . Achievement::TYPE_TEAM,
                Rule::exists('athletes', 'id')
                    ->whereNull('deleted_at'),
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'level' => [
                'required',
                Rule::in([
                    Achievement::LEVEL_INTERNAL,
                    Achievement::LEVEL_KAMPUS,
                    Achievement::LEVEL_DAERAH,
                    Achievement::LEVEL_NASIONAL,
                    Achievement::LEVEL_INTERNASIONAL,
                ]),
            ],

            'category' => [
                'nullable',
                'string',
                'max:255',
            ],

            'year' => [
                'required',
                'integer',
                'min:1900',
                'max:' . now()->year,
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'remove_image' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Jenis prestasi wajib dipilih.',
            'type.in' => 'Jenis prestasi tidak valid.',

            'athlete_id.required_if' =>
                'Atlet wajib dipilih untuk prestasi individu.',

            'athlete_id.prohibited_if' =>
                'Prestasi tim tidak boleh dikaitkan dengan satu atlet.',

            'athlete_id.exists' =>
                'Atlet yang dipilih tidak ditemukan.',

            'title.required' => 'Judul prestasi wajib diisi.',

            'level.required' => 'Tingkat prestasi wajib dipilih.',
            'level.in' => 'Tingkat prestasi tidak valid.',

            'year.required' => 'Tahun prestasi wajib diisi.',
            'year.integer' => 'Tahun prestasi harus berupa angka.',
            'year.min' => 'Tahun prestasi tidak valid.',
            'year.max' => 'Tahun prestasi tidak boleh melebihi tahun berjalan.',

            'image.image' => 'File prestasi harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ];
    }
}