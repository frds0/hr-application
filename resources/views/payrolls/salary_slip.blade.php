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
                        <h3>Salary Slip {{ $payroll->employee->fullname }}</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/payrolls">Payrolls</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Salary Slip
                                <li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="" class="fw-bold">Employee Name</label>
                            <p>{{ $payroll->employee->fullname }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Salary</label>
                            <p>{{ number_format($payroll->salry, 0) }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Bonuses</label>
                            <p>{{ number_format($payroll->bonuses, 0) }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Deductions</label>
                            <p>{{ number_format($payroll->deductions, 0) }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Nett Salary</label>
                            <p>{{ number_format($payroll->net_salary, 0) }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Pay Date</label>
                            <p>{{ \Carbon\Carbon::parse($payroll->pay_date)->format('d F Y') }}</p>
                        </div>

                        <a href="{{ route('payrolls.index') }}" class="btn btn-info">Back to List</a>
                        {{-- FUNCTION BELUM DIBUAT --}}
                        <form action="{{ route('payrolls.print_payroll', $payroll->id) }}" style="display: inline">
                            <button type="submit" class="btn btn-primary">Print</button>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
