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
                        <h3>Edit Payroll</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/payrolls">Payrolls</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Payroll</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('payrolls.update', $payroll->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="" class="form-label">Employee</label>
                                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror">
                                    <option value="" selected disabled>Select an Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            @if ($employee->id == $payroll->employee_id) selected @endif>{{ $employee->fullname }}
                                        </option>
                                    @endforeach

                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Salary</label>
                                <input type="number"
                                    class="form-control @error('salary') is-invalid @enderror remove-arrow" name="salary"
                                    value="{{ floor($payroll->salary) }}" required>
                                @error('salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Bonuses</label>
                                <input type="number"
                                    class="form-control @error('bonuses') is-invalid @enderror remove-arrow" name="bonuses"
                                    value="{{ floor($payroll->bonuses) }}" required>
                                @error('bonuses')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Deductions</label>
                                <input type="number"
                                    class="form-control @error('deductions') is-invalid @enderror remove-arrow"
                                    name="deductions" value="{{ floor($payroll->deductions) }}" required>
                                @error('deductions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- HANDLING NETT SALARY MENGGUNAKAN JAVASCRIPT AUTO TAMBAH KURANG --}}
                            <div class="mb-3">
                                <label for="" class="form-label">Nett Salary</label>
                                <input type="number"
                                    class="form-control @error('net_salary') is-invalid @enderror remove-arrow"
                                    name="net_salary" value="{{ floor($payroll->net_salary) }}" required>
                                @error('net_salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Pay Date</label>
                                <input type="date"
                                    class="form-control @error('pay_date') is-invalid @enderror flatpickr-no-config"
                                    value="{{ @old('pay_date', $payroll->pay_date) }}" name="pay_date" required>
                                @error('pay_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('payrolls.index') }}" class="btn btn-info">Back to List</a>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
