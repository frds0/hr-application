@extends('layouts.dashboard')

@section('content')
    <div class="page-content">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Payrolls</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Payrolls</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        @if (session('role') == 'HR')
                            <div class="d-flex">
                                <a href="{{ route('payrolls.create') }}" class="btn btn-primary mb-3 ms-2">New Payroll</a>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th class="text-center">Fullname</th>
                                    <th class="text-center">Salary</th>
                                    <th class="text-center">Bonuses</th>
                                    <th class="text-center">Deduction</th>
                                    <th class="text-center">Nett Salary</th>
                                    <th class="text-center">Pay Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payrolls as $payroll)
                                    <tr>
                                        <td>{{ $payroll->employee->fullname }}</td>
                                        <td class="text-center">Rp {{ number_format($payroll->salary, 0) }}</td>
                                        <td class="text-center">Rp {{ number_format($payroll->bonuses, 0) }}</td>
                                        <td class="text-center">Rp {{ number_format($payroll->deductions, 0) }}</td>
                                        <td class="text-center">Rp {{ number_format($payroll->net_salary, 0) }}</td>
                                        <td class="text-center">{{ $payroll->pay_date }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('payrolls.salary_slip', $payroll->id) }}"
                                                class="btn btn-info btn-sm mt-1">Slip Salary</a>
                                            @if (session('role') == 'HR')
                                                <a href="{{ route('payrolls.edit', $payroll->id) }}"
                                                    class="btn btn-warning btn-sm mt-1">Edit</a>

                                                <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST"
                                                    style="display: inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-sm btn-danger mt-1"
                                                        onclick="return confirm('Delete Payroll {{ $payroll->employee->fullname }}?')">Delete</button>
                                                </form>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
