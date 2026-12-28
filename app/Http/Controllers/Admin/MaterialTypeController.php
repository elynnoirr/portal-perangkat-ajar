<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaterialType;
use App\Http\Requests\MaterialTypeRequest;
use Illuminate\Support\Str;

class MaterialTypeController extends Controller
{
    public function index()
    {
        $materialTypes = MaterialType::withCount('teachingMaterials')->paginate(10);
        return view('admin.material-types.index', compact('materialTypes'));
    }

    public function create()
    {
        return view('admin.material-types.create');
    }

    public function store(MaterialTypeRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        MaterialType::create($data);

        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil ditambahkan.');
    }

    public function edit(MaterialType $materialType)
    {
        return view('admin.material-types.edit', compact('materialType'));
    }

    public function update(MaterialTypeRequest $request, MaterialType $materialType)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $materialType->update($data);

        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil diperbarui.');
    }

    public function destroy(MaterialType $materialType)
    {
        $materialType->delete();
        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil dihapus.');
    }
}
