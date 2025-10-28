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
                        <h3>Detail Employee</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/">Employees</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detail</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="" class="fw-bold">Fullname</label>
                                    <p>{{ $employee->fullname }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Departement</label>
                                    <p>{{ $employee->department->name }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Role</label>
                                    <p>{{ $employee->role->title }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Email</label>
                                    <p>{{ $employee->email }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Phone Number</label>
                                    <p>{{ $employee->phone_number }}</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label for="" class="fw-bold">Birth Date</label>
                                    <p>{{ \Carbon\Carbon::parse($employee->birth_date)->format('d F Y') }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Address</label>
                                    <p>{{ $employee->address }}</p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Status</label>
                                    <p>
                                        @if ($employee->status == 'active')
                                            <span class="badge text-bg-success">Active</span>
                                        @else
                                            <span class="badge text-bg-success">Non-Active</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="fw-bold">Salary</label>
                                    <p>{{ number_format($employee->salary, 0) }}</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <a href="{{ route('employees.index') }}" class="btn btn-info">Back to List</a>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
