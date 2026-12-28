<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeachingMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'material_type_id' => 'required|exists:material_types,id',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string|max:255',
            'semester' => 'required|string|max:100',
            'file_url' => 'required|string',
            'file_type' => 'required|string|max:50',
            'file_size' => 'required|string|max:50',
            'status' => 'required|string|in:published,draft',
            'published_at' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'material_type_id.required' => 'Jenis perangkat ajar wajib dipilih.',
            'material_type_id.exists' => 'Jenis perangkat ajar tidak valid.',
            'title.required' => 'Judul perangkat ajar wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'author.required' => 'Penulis/dosen wajib diisi.',
            'semester.required' => 'Semester wajib diisi.',
            'file_url.required' => 'Tautan berkas (URL) wajib diisi.',
            'file_type.required' => 'Format berkas wajib diisi.',
            'file_size.required' => 'Ukuran berkas wajib diisi.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}
