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
                        <h3>Create Leave Request</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/leave_requests">Leave Requests</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Leave Request</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @if (session('role') == 'HR')
                            <form action="{{ route('leave_requests.store') }}" method="POST">
                                @csrf
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="" class="form-label">Employee</label>
                                        <select name="employee_id"
                                            class="form-select @error('employee_id') is-invalid @enderror">
                                            <option value="" selected disabled>Select an Employee</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->fullname }}</option>
                                            @endforeach

                                        </select>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Leave Type</label>
                                        <input type="text" class="form-control" name="leave_type" required>
                                        @error('leave_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Start Date</label>
                                        <input type="date"
                                            class="form-control @error('start_date') is-invalid @enderror flatpickr-no-config"
                                            value="{{ @old('start_date') }}" name="start_date" required>
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">End Date</label>
                                        <input type="date"
                                            class="form-control @error('end_date') is-invalid @enderror flatpickr-no-config"
                                            value="{{ @old('end_date') }}" name="end_date" required>
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Status</label>
                                        <select name="status" id="status"
                                            class="form-select @error('status') is-invalid @enderror">
                                            <option value="" disabled selected>Select Status</option>
                                            <option value="pending">Pending</option>
                                            <option value="accept">Accept</option>
                                            <option value="reject">Reject</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('leave_requests.index') }}" class="btn btn-info">Back to List</a>
                            </form>
                        @else
                            <form action="{{ route('leave_requests.store') }}" method="POST">
                                @csrf

                                <div class="col-md-6">

                                    {{-- <div class="mb-3">
                                        <label for="" class="form-label">Employee</label>
                                        <select name="employee_id"
                                            class="form-select @error('employee_id') is-invalid @enderror">
                                            <option value="" selected disabled>Select an Employee</option>
                                            @foreach ($employees as $employee)
                                                <option
                                                    value="{{ $employee->id }}"@if (session('employee_id') == $employee->id) selected @endif>
                                                    {{ $employee->fullname }}</option>
                                            @endforeach

                                        </select>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> --}}

                                    <input type="hidden" name="employee_id" value="{{ session('employee_id') }}"
                                        id="">
                                    <div class="mb-3">
                                        <label for="" class="form-label">Leave Type</label>
                                        <input type="text" class="form-control" name="leave_type" required>
                                        @error('leave_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Start Date</label>
                                        <input type="date"
                                            class="form-control @error('start_date') is-invalid @enderror flatpickr-no-config"
                                            value="{{ @old('start_date') }}" name="start_date" required>
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">End Date</label>
                                        <input type="date"
                                            class="form-control @error('end_date') is-invalid @enderror flatpickr-no-config"
                                            value="{{ @old('end_date') }}" name="end_date" required>
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3" style="display: none">
                                        <label for="" class="form-label">Status</label>
                                        <select name="status" id="status"
                                            class="form-select @error('status') is-invalid @enderror">
                                            {{-- <option value="" disabled selected>Select Status</option> --}}
                                            <option value="pending" selected>Pending</option>
                                            <option value="accept">Accept</option>
                                            <option value="reject">Reject</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('leave_requests.index') }}" class="btn btn-info">Back to List</a>
                            </form>
                        @endif
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
