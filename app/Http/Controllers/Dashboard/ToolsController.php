<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;

class ToolsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tools = Tool::orderBy('id', 'desc')->paginate(10);
        return view('dashboard.tools.index', compact('tools'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.tools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'حقل اسم المهارة مطلوب.',
        ]);

        Tool::create($data);

        \Illuminate\Support\Facades\Cache::forget('home_tools');

        return redirect()->route('dashboard.tools.index')->with('success', 'تمت إضافة المهارة بنجاح');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tool = Tool::findOrFail($id);
        return view('dashboard.tools.edit', compact('tool'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'حقل اسم المهارة مطلوب.',
        ]);

        $tool = Tool::findOrFail($id);
        $tool->update($data);

        \Illuminate\Support\Facades\Cache::forget('home_tools');

        return redirect()->route('dashboard.tools.index')->with('success', 'تم تحديث المهارة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tool = Tool::findOrFail($id);
        $tool->delete();

        \Illuminate\Support\Facades\Cache::forget('home_tools');

        return redirect()->route('dashboard.tools.index')->with('success', 'تم حذف المهارة بنجاح');
    }
}
