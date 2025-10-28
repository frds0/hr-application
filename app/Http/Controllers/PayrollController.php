<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        if (session('role') == 'HR') {
            $payrolls = Payroll::all();
        } else {
            $payrolls = Payroll::where('employee_id', session('employee_id'))->get();
        }
        // dd($payrolls);
        return view('payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('payrolls.create', compact('employees'));
    }

    public function salary_slip($id)
    {
        $payroll = Payroll::find($id);
        // $employee = Employee::find($payroll->employee_id);
        // dd($payroll);

        return view('payrolls.salary_slip', compact('payroll'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required',
            'salary' => 'required|numeric',
            'bonuses' => 'required|numeric',
            'deductions' => 'required|numeric',
            'net_salary' => 'required|numeric', # HANDLING NETT SALARY MENGGUNAKAN JAVASCRIPT AUTO TAMBAH KURANG
            'pay_date' => 'required|date'
        ]);

        Payroll::create($validated);

        return redirect()->route('payrolls.index')->with('success', 'Payroll Created Successfull');
    }

    public function edit(Payroll $payroll)
    {
        $employees = Employee::all();

        return view('payrolls.edit', compact('employees', 'payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'employee_id' => 'required',
            'salary' => 'required|numeric',
            'bonuses' => 'required|numeric',
            'deductions' => 'required|numeric',
            'net_salary' => 'required|numeric',
            'pay_date' => 'required|date'
        ]);

        $payroll->update($validated);

        return redirect()->route('payrolls.index')->with('success', 'Payroll Updated Successfull');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('payrolls.index')->with('success', 'Payroll Deleted Successfull');
    }
}
