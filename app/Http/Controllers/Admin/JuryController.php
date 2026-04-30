<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class JuryController extends Controller
{
    public function index()
    {
        $juries = User::where('role', 'jury')->orderBy('name')->get();

        return view('admin.juries.index', compact('juries'));
    }

    public function create()
    {
        return view('admin.juries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'jury',
        ]);

        return redirect()->route('admin.juries.index')->with('status', 'Jüri başarıyla eklendi.');
    }

    public function edit(User $jury)
    {
        abort_unless($jury->isJury(), 404);

        return view('admin.juries.edit', compact('jury'));
    }

    public function update(Request $request, User $jury)
    {
        abort_unless($jury->isJury(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($jury->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $jury->name = $data['name'];
        $jury->email = $data['email'];
        if (! empty($data['password'])) {
            $jury->password = Hash::make($data['password']);
        }
        $jury->save();

        return redirect()->route('admin.juries.index')->with('status', 'Jüri bilgileri güncellendi.');
    }

    public function destroy(User $jury)
    {
        abort_unless($jury->isJury(), 404);

        $jury->delete();

        return redirect()->route('admin.juries.index')->with('status', 'Jüri silindi.');
    }
}
