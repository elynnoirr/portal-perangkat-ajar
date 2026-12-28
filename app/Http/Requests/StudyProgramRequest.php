<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:50',
            'accreditation' => 'required|string|max:50',
            'duration' => 'required|string|max:100',
            'description' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'level.required' => 'Jenjang wajib diisi.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'duration.required' => 'Durasi wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
        ];
    }
}
