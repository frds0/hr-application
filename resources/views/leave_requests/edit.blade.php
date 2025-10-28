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
                        <h3>Edit Leave Request {{ $leave_request->employee->fullname }}</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/leave_requests">Leave Requests</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Leave Request</li>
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

                        <form action="{{ route('leave_requests.update', $leave_request->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="" class="form-label">Employee</label>
                                <select name="#" class="form-select @error('employee_id') is-invalid @enderror"
                                    disabled>
                                    <option value="" selected>Select an Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" @disabled(true)
                                            @if ($employee->id == $leave_request->employee_id) selected @endif>
                                            {{ $employee->fullname }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="employee_id" value="{{ $leave_request->employee_id }}">
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Leave Type</label>
                                <input type="text" class="form-control" name="leave_type"
                                    value="{{ $leave_request->leave_type }}" required>
                                @error('leave_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Start Date</label>
                                <input type="date"
                                    class="form-control @error('start_date') is-invalid @enderror flatpickr-no-config"
                                    value="{{ @old('start_date', $leave_request->start_date) }}" name="start_date"
                                    required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">End Date</label>
                                <input type="date"
                                    class="form-control @error('end_date') is-invalid @enderror flatpickr-no-config"
                                    value="{{ @old('end_date', $leave_request->end_date) }}" name="end_date" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Status</label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>Select Status</option>
                                    <option value="pending" @if ($leave_request->status == 'pending') selected @endif>Pending
                                    </option>
                                    <option value="accept" @if ($leave_request->status == 'accept') selected @endif>Accept</option>
                                    <option value="reject" @if ($leave_request->status == 'reject') selected @endif>Reject</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('leave_requests.index') }}" class="btn btn-info">Back to List</a>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
