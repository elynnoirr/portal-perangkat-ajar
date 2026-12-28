<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Announcement;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\MaterialType;
use App\Models\TeachingMaterial;
use App\Http\Requests\NewsRequest;
use App\Http\Requests\AnnouncementRequest;
use App\Http\Requests\StudyProgramRequest;
use App\Http\Requests\FacilityRequest;
use App\Http\Requests\MaterialTypeRequest;
use App\Http\Requests\TeachingMaterialRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali di Panel Admin UPB.');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda tidak memiliki hak akses administrator.']);
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah keluar dari panel admin.');
    }

    public function dashboard()
    {
        $stats = [
            'news_count' => News::count(),
            'announcements_count' => Announcement::count(),
            'study_programs_count' => StudyProgram::count(),
            'facilities_count' => Facility::count(),
            'material_types_count' => MaterialType::count(),
            'teaching_materials_count' => TeachingMaterial::count(),
            'total_downloads' => TeachingMaterial::sum('download_count'),
        ];

        $recent_materials = TeachingMaterial::with(['materialType', 'studyProgram'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_materials'));
    }

    // NEWS CRUD
    public function newsIndex()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function newsCreate()
    {
        return view('admin.news.create');
    }

    public function newsStore(NewsRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $data['published_at'] ?? now();
        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function newsEdit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function newsUpdate(NewsRequest $request, News $news)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function newsDestroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    // ANNOUNCEMENTS CRUD
    public function announcementsIndex()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function announcementsCreate()
    {
        return view('admin.announcements.create');
    }

    public function announcementsStore(AnnouncementRequest $request)
    {
        $data = $request->validated();
        $data['is_important'] = $request->boolean('is_important');
        $data['published_at'] = $data['published_at'] ?? now();
        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function announcementsEdit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function announcementsUpdate(AnnouncementRequest $request, Announcement $announcement)
    {
        $data = $request->validated();
        $data['is_important'] = $request->boolean('is_important');
        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function announcementsDestroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    // STUDY PROGRAMS CRUD
    public function studyProgramsIndex()
    {
        $studyPrograms = StudyProgram::withCount('teachingMaterials')->paginate(10);
        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function studyProgramsCreate()
    {
        return view('admin.study-programs.create');
    }

    public function studyProgramsStore(StudyProgramRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function studyProgramsEdit(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function studyProgramsUpdate(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function studyProgramsDestroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }

    // FACILITIES CRUD
    public function facilitiesIndex()
    {
        $facilities = Facility::latest()->paginate(10);
        return view('admin.facilities.index', compact('facilities'));
    }

    public function facilitiesCreate()
    {
        return view('admin.facilities.create');
    }

    public function facilitiesStore(FacilityRequest $request)
    {
        $data = $request->validated();
        $data['image_url'] = $data['image_url'] ?? '/images/fasilitas/fasilitas-default.svg';
        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function facilitiesEdit(Facility $facility)
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function facilitiesUpdate(FacilityRequest $request, Facility $facility)
    {
        $data = $request->validated();
        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function facilitiesDestroy(Facility $facility)
    {
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    // MATERIAL TYPES CRUD
    public function materialTypesIndex()
    {
        $materialTypes = MaterialType::withCount('teachingMaterials')->paginate(10);
        return view('admin.material-types.index', compact('materialTypes'));
    }

    public function materialTypesCreate()
    {
        return view('admin.material-types.create');
    }

    public function materialTypesStore(MaterialTypeRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        MaterialType::create($data);

        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil ditambahkan.');
    }

    public function materialTypesEdit(MaterialType $materialType)
    {
        return view('admin.material-types.edit', compact('materialType'));
    }

    public function materialTypesUpdate(MaterialTypeRequest $request, MaterialType $materialType)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $materialType->update($data);

        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil diperbarui.');
    }

    public function materialTypesDestroy(MaterialType $materialType)
    {
        $materialType->delete();
        return redirect()->route('admin.material-types.index')->with('success', 'Jenis perangkat ajar berhasil dihapus.');
    }

    // TEACHING MATERIALS CRUD
    public function teachingMaterialsIndex()
    {
        $teachingMaterials = TeachingMaterial::with(['materialType', 'studyProgram'])->latest()->paginate(10);
        return view('admin.teaching-materials.index', compact('teachingMaterials'));
    }

    public function teachingMaterialsCreate()
    {
        $materialTypes = MaterialType::all();
        $studyPrograms = StudyProgram::all();
        return view('admin.teaching-materials.create', compact('materialTypes', 'studyPrograms'));
    }

    public function teachingMaterialsStore(TeachingMaterialRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title'] . '-' . Str::random(5));
        $data['published_at'] = $data['published_at'] ?? now();
        TeachingMaterial::create($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil ditambahkan.');
    }

    public function teachingMaterialsEdit(TeachingMaterial $teachingMaterial)
    {
        $materialTypes = MaterialType::all();
        $studyPrograms = StudyProgram::all();
        return view('admin.teaching-materials.edit', compact('teachingMaterial', 'materialTypes', 'studyPrograms'));
    }

    public function teachingMaterialsUpdate(TeachingMaterialRequest $request, TeachingMaterial $teachingMaterial)
    {
        $data = $request->validated();
        $teachingMaterial->update($data);

        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil diperbarui.');
    }

    public function teachingMaterialsDestroy(TeachingMaterial $teachingMaterial)
    {
        $teachingMaterial->delete();
        return redirect()->route('admin.teaching-materials.index')->with('success', 'Perangkat ajar berhasil dihapus.');
    }

    // SITE PROFILES (Placeholder / Simple Management)
    public function siteProfilesIndex()
    {
        return view('admin.site-profiles.index');
    }
}
