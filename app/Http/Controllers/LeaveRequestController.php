<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        if (session('role') == 'HR') {
            $leave_requests = LeaveRequest::all();
        } else {
            $leave_requests = LeaveRequest::where('employee_id', session('employee_id'))->get();
        }

        return view('leave_requests.index', compact('leave_requests'));
    }

    public function create()
    {
        $employees = Employee::all();

        return view('leave_requests.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required',
            'leave_type' => 'required|string|max:128',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|string'
        ]);

        LeaveRequest::create($validated);

        return redirect()->route('leave_requests.index')->with('success', 'Leave Requests Has Been Created!');
    }

    public function edit(LeaveRequest $leave_request)
    {
        $employees = Employee::all();

        return view('leave_requests.edit', compact('employees', 'leave_request'));
    }

    public function update(Request $request, LeaveRequest $leave_request)
    {
        $validated = $request->validate([
            'employee_id' => 'required',
            'leave_type' => 'required|string|max:128',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|string'
        ]);

        $leave_request->update($validated);

        return redirect()->route('leave_requests.index')->with('success', 'Leave Requests Has Been Updated!');
    }

    public function destroy(LeaveRequest $leave_request)
    {
        $leave_request->delete();

        return redirect()->route('leave_requests.index')->with('success', 'Leave Requests Has Been Deleted!');
    }

    public function pending(int $id)
    {
        $task = LeaveRequest::find($id);
        $task->update(['status' => 'pending']);

        return redirect()->route('leave_requests.index')->with('success', 'Leave Request Update Pending Successfull');
    }

    public function accept(int $id)
    {
        $task = LeaveRequest::find($id);
        $task->update(['status' => 'accept']);

        return redirect()->route('leave_requests.index')->with('success', 'Leave Request Update Accept Successfull');
    }

    public function reject(int $id)
    {
        $task = LeaveRequest::find($id);
        $task->update(['status' => 'reject']);

        return redirect()->route('leave_requests.index')->with('success', 'Leave Request Update Reject Successfull');
    }
}
