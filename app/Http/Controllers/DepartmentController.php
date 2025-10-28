<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:125',
            'description' => 'required|string|max:255',
            'status' => 'required|string'
        ]);

        Department::create($validated);
        return redirect()->route('departments.index')->with('success', 'Department Created Successfull');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:125',
            'description' => 'required|string|max:255',
            'status' => 'required|string'
        ]);

        $department->update($validated);
        return redirect()->route('departments.index')->with('success', 'Department Updated Successfull');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department Deleted Successfull');
    }
}
