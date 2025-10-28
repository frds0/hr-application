<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Presence;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $employee_id = auth()->user()->employee_id;
        $employee = Employee::find($employee_id);

        $employeeCount = Employee::count();
        $departmentCount = Department::count();
        $presenceCount = Presence::count();
        $payrollCount = Payroll::count();

        $tasksLast = Task::latest()->take(4)->get();

        return view('dashboard.index', compact('employee', 'employeeCount', 'departmentCount', 'presenceCount', 'payrollCount', 'tasksLast'));
    }

    public function data_presence()
    {
        $data = Presence::where('status', 'present')
            ->selectRaw('MONTH(date) as month, YEAR(date) as year, COUNT(*) as total_present')
            ->groupBy('year', 'month')
            // ->orderBy('month', 'asc')
            ->get();

        $temp = [];
        $i = 0;

        foreach ($data as $item) {
            $temp[$i] = $item->total_present;
            $i++;
        }

        return response()->json($temp);
    }
    // public function data_presence()
    // {
    //     $months = Presence::where('status', 'present')
    //         ->selectRaw('MONTH(date) as month')
    //         ->groupBy('month')
    //         ->orderBy('month', 'asc')
    //         ->get();

    //     $tempMonth = [];
    //     $i = 0;
    //     foreach ($months as $month) {
    //         $tempMonth[$i] = $month->month;
    //         $i++;
    //     }

    //     $data = Presence::where('status', 'present')
    //         ->selectRaw('MONTH(date) as month, YEAR(date) as year, COUNT(*) as total_present')
    //         ->groupBy('year', 'month')
    //         // ->orderBy('month', 'asc')
    //         ->get();

    //     $temp = [];
    //     $i = 0;

    //     foreach ($data as $item) {
    //         $temp[$i] = $item->total_present;
    //         $i++;
    //     }

    //     dd($tempMonth, $temp);

    //     return response()->json($temp);
    // }
}
