<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteProfileController extends Controller
{
    public function index()
    {
        return view('admin.site-profiles.index');
    }

    public function edit()
    {
        return view('admin.site-profiles.edit');
    }

    public function update(Request $request)
    {
        return redirect()->route('admin.site-profiles.index')->with('success', 'Profil situs berhasil diperbarui.');
    }
}
