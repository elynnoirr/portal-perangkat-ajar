<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeachingMaterial;
use App\Models\MaterialType;
use App\Models\StudyProgram;
use App\Http\Requests\TeachingMaterialRequest;
use Illuminate\Support\Str;

class TeachingMaterialController extends Controller
{
    public function index()
    {
        $teachingMaterials = TeachingMaterial::with(['materialType', 'studyProgram'])->latest()->paginate(10);
        return view('admin.teaching-materials.index', compact('teachingMaterials'));
    }

    public function create()
    {
        $materialTypes = MaterialType::all();
        $studyPrograms = StudyProgram::all();
        return view('admin.teaching-materials.create', compact('materialTypes', 'studyPrograms'));
    }

    public function store(TeachingMaterialRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title'] . '-' . Str::random(5));
        $data['published_at'] = $data['published_at'] ?? now();
        TeachingMaterial::create($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil ditambahkan.');
    }

    public function edit(TeachingMaterial $teachingMaterial)
    {
        $materialTypes = MaterialType::all();
        $studyPrograms = StudyProgram::all();
        return view('admin.teaching-materials.edit', compact('teachingMaterial', 'materialTypes', 'studyPrograms'));
    }

    public function update(TeachingMaterialRequest $request, TeachingMaterial $teachingMaterial)
    {
        $data = $request->validated();
        $teachingMaterial->update($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil diperbarui.');
    }

    public function destroy(TeachingMaterial $teachingMaterial)
    {
        $teachingMaterial->delete();
        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil dihapus.');
    }
}
