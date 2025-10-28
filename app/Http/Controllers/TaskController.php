<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        if (session('role') == 'HR') {
            $tasks = Task::all();
        } else {
            $tasks = Task::where('assign_to', session('employee_id'))->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function create()
    {
        $employees = Employee::all();

        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        // Membuat validasi
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assign_to' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        // Jika berhasil
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task Created Successfull');
    }

    public function edit(Task $task)
    {
        $employees = Employee::all();

        return view('tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task)
    {
        // Membuat validasi
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assign_to' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        // Jika berhasil
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task Updated Successfull');
    }

    public function pending(int $id)
    {
        $task = Task::find($id);
        $task->update(['status' => 'Pending']);

        return redirect()->route('tasks.index')->with('success', 'Task Update Pending Successfull');
    }

    public function done(int $id)
    {
        $task = Task::find($id);
        $task->update(['status' => 'Done']);

        return redirect()->route('tasks.index')->with('success', 'Task Update Done Successfull');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task Deleted Successfull');
    }
}
