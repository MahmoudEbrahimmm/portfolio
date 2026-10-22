<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('dashboard.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone'     => ['required', 'string', 'max:20', 'min:10'],
            'national'  => ['nullable', 'string', 'size:14', 'unique:users,national'],
            'address'   => ['nullable', 'string', 'max:255'],
            'role'      => ['required', 'in:admin,staff,user'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'     => 'الاسم مطلوب',
            'email.required'    => 'البريد الإلكتروني مطلوب',
            'email.unique'      => 'البريد الإلكتروني مسجل بالفعل',
            'phone.required'    => 'رقم الهاتف مطلوب',
            'role.required'     => 'يرجى تحديد الدور الوظيفي',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min'      => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
            'password.confirmed'=> 'تأكيد كلمة المرور غير متطابق',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'national' => $request->national ?? null,
            'address'  => $request->address ?? null,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('dashboard.users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('dashboard.users.show', ['item' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('dashboard.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => [
                'required',
                'string',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone'     => ['nullable', 'string', 'max:20', 'min:10'],
            'national'  => [
                'nullable',
                'string',
                'size:14',
                Rule::unique('users', 'national')->ignore($user->id),
            ],
            'address'   => ['nullable', 'string', 'max:255'],
            'role'      => ['required', 'in:admin,staff,user'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = $request->only(['name', 'email', 'phone', 'national', 'address', 'role']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('dashboard.users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('dashboard.users.index')
            ->with('success', 'تم حدذ المستخدم بنجاح');
    }
}
