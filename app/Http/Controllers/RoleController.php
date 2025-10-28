<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {

        return view('roles.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:125',
            'description' => 'required|string|max:255'
        ]);

        Role::create($validated);
        return redirect()->route('roles.index')->with('success', 'Role Created Successfull')->with('error', 'Role Created Failed');
    }

    public function edit(Role $role) # Terdapat 2 metode $id memanggil idnya atau pakai cara yang dipakai sekarang (Langsung panggil Role Model)
    {
        // $roles = Role::find($id); # Memanggil find dengan parameter id diatas

        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:125',
            'description' => 'required|string|max:255'
        ]);

        $role->update($validated);
        return redirect()->route('roles.index')->with('success', 'Role Updated Successfull')->with('error', 'Role Failed Updated');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role Deleted Successfull')->with('error', 'Role Failed Deleted');
    }
}
