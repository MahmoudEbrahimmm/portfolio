<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Traits\UploadImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectsController extends Controller
{
    use UploadImageTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest('created_at')->paginate(10);
        return view('dashboard.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Detect if PHP silently rejected the file due to upload_max_filesize or post_max_size
        if ($request->server('CONTENT_LENGTH') > 0 && empty($_FILES) && empty($_POST)) {
            return back()->withErrors(['image' => 'حجم الصورة يتجاوز الحد المسموح به على السيرفر. يرجى استخدام صورة أصغر من 2 ميجابايت أو تواصل مع المطور لرفع الحد.'])->withInput();
        }

        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'link'        => ['required', 'string', 'max:255'],
            'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:51200'],
        ], [
            'name.required'        => 'حقل اسم المشروع مطلوب.',
            'description.required' => 'حقل وصف المشروع مطلوب.',
            'link.required'        => 'حقل رابط المشروع مطلوب.',
            'image.required'       => 'صورة المشروع مطلوبة.',
            'image.image'          => 'الملف المرفوع يجب أن يكون صورة صالحة.',
            'image.mimes'          => 'صيغ الصور المسموح بها: jpg, jpeg, png, gif, webp, svg.',
            'image.max'            => 'حجم الصورة يتجاوز الحد المسموح (50MB). يرجى اختيار ملف أصغر.',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/photo');
            if (!$data['image']) {
                return back()->withErrors(['image' => 'فشل رفع الصورة. تأكد أن الملف صالح وحاول مرة أخرى.'])->withInput();
            }
        }

        Project::create($data);

        // Invalidate frontend cache
        Cache::forget('home_projects');
        Cache::forget('home_tools');
        Cache::forget('all_projects_count');

        return redirect()->route('dashboard.projects.index')->with('success', 'تمت إضافة المشروع وحفظ الصورة في public/uploads/photo بنجاح');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('dashboard.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'link'        => ['required', 'string', 'max:255'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:102400'],
        ], [
            'name.required'        => 'حقل اسم المشروع مطلوب.',
            'description.required' => 'حقل وصف المشروع مطلوب.',
            'link.required'        => 'حقل رابط المشروع مطلوب.',
            'image.image'          => 'الملف المرفوع يجب أن يكون صورة صالحة.',
            'image.mimes'          => 'صيغ الصور المسموح بها: jpg, jpeg, png, gif, webp, svg.',
            'image.max'            => 'حجم الصورة كبير جداً.',
        ]);

        $project = Project::findOrFail($id);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/photo', $project->image);
        }

        $project->update($data);

        // Invalidate frontend cache
        Cache::forget('home_projects');
        Cache::forget('all_projects_count');

        return redirect()->route('dashboard.projects.index')->with('success', 'تم تحديث المشروع والصورة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $this->deleteOldImage($project->image);
        $project->delete();

        // Invalidate frontend cache
        Cache::forget('home_projects');
        Cache::forget('all_projects_count');

        return redirect()->route('dashboard.projects.index')->with('success', 'تم حذف المشروع والصورة بنجاح');
    }
}
