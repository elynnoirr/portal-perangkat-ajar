<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\MaterialType;
use App\Models\TeachingMaterial;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Facility;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $studyPrograms = StudyProgram::take(4)->get();
        $teachingMaterials = TeachingMaterial::with(['materialType', 'studyProgram'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();
        $news = News::latest('published_at')->take(3)->get();
        $announcements = Announcement::latest('published_at')->take(3)->get();

        return view('portal.home', compact('studyPrograms', 'teachingMaterials', 'news', 'announcements'));
    }

    public function profile()
    {
        return view('portal.profile');
    }

    public function studyPrograms(Request $request)
    {
        $studyPrograms = StudyProgram::withCount('teachingMaterials')->get();
        return view('portal.study-programs.index', compact('studyPrograms'));
    }

    public function studyProgramDetail($slug)
    {
        $program = StudyProgram::with(['teachingMaterials' => function($q) {
            $q->where('status', 'published')->with('materialType');
        }])->where('slug', $slug)->firstOrFail();

        return view('portal.study-programs.show', [
            'program' => $program,
            'materials' => $program->teachingMaterials
        ]);
    }

    public function teachingMaterials(Request $request)
    {
        $query = TeachingMaterial::with(['materialType', 'studyProgram'])
            ->where('status', 'published');

        // Pencarian judul atau penulis
        if ($search = $request->input('q')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter jenis perangkat ajar
        if ($typeId = $request->input('type_id')) {
            $query->where('material_type_id', $typeId);
        }

        // Filter program studi
        if ($programId = $request->input('study_program_id')) {
            $query->where('study_program_id', $programId);
        }

        // Urutan (sorting)
        $sort = $request->input('sort', 'latest');
        if ($sort === 'popular') {
            $query->orderBy('download_count', 'desc');
        } else {
            $query->latest('published_at');
        }

        $materials = $query->paginate(9)->withQueryString();
        $types = MaterialType::all();
        $studyPrograms = StudyProgram::all();

        return view('portal.teaching-materials.index', [
            'materials' => $materials,
            'types' => $types,
            'study_programs' => $studyPrograms,
            'search' => $search,
            'selectedTypeId' => $typeId,
            'selectedProgramId' => $programId,
            'sort' => $sort,
        ]);
    }

    public function teachingMaterialDetail($slug)
    {
        $material = TeachingMaterial::with(['materialType', 'studyProgram'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('portal.teaching-materials.show', compact('material'));
    }

    public function downloadMaterial($slug)
    {
        $material = TeachingMaterial::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $material->increment('download_count');

        return redirect($material->file_url);
    }

    public function news(Request $request)
    {
        $news = News::latest('published_at')->paginate(9);
        return view('portal.news.index', compact('news'));
    }

    public function newsDetail($slug)
    {
        $item = News::where('slug', $slug)->firstOrFail();
        $recentNews = News::where('id', '!=', $item->id)->latest('published_at')->take(3)->get();

        return view('portal.news.show', [
            'item' => $item,
            'recent_news' => $recentNews
        ]);
    }

    public function announcements()
    {
        $announcements = Announcement::latest('published_at')->paginate(10);
        return view('portal.announcements.index', compact('announcements'));
    }

    public function facilities()
    {
        $facilities = Facility::all();
        return view('portal.facilities.index', compact('facilities'));
    }
}
