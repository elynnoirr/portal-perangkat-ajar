<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Http\Requests\StudyProgramRequest;
use Illuminate\Support\Str;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::withCount('teachingMaterials')->paginate(10);
        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
