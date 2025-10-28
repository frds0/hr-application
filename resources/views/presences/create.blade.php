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
                        <h3>Create Precence</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/precences">Precences</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Precence</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        @if (session('role') == 'HR')
                            <form action="{{ route('presences.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Employee</label>
                                            <select name="employee_id" id="employee_id"
                                                class="form-select @error('employee_id') is-invalid @enderror">
                                                <option value="" disabled selected>Select Employee</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id }}">
                                                        {{ $employee->fullname }}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Check In</label>
                                            <input type="datetime" class="form-control flatpickr-with-time"
                                                placeholder="Select Check In" name="check_in" required>
                                            @error('check_in')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Check Out</label>
                                            <input type="datetime" class="form-control flatpickr-with-time"
                                                placeholder="Select Check Out" name="check_out" required>
                                            @error('check_out')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Date</label>
                                            <input type="date" class="form-control flatpickr-no-config"
                                                placeholder="Select Check Out" name="date" required>
                                            @error('date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Status</label>
                                            <select name="status" id="status"
                                                class="form-select @error('status') is-invalid @enderror">
                                                <option value="" disabled selected>Select Status</option>
                                                <option value="present">Present</option>
                                                <option value="absent">Absent</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                    <a href="{{ route('departments.index') }}" class="btn btn-sm btn-info">Back to List</a>
                                </div>
                            </form>
                        @else
                            <form action="{{ route('presences.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Employee</label>
                                            <select name="employee_id" id="employee_id" disabled
                                                class="form-select @error('employee_id') is-invalid @enderror">
                                                <option value="" disabled selected>Select Employee</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id }}"
                                                        @if (session('employee_id') == $employee->id) selected @endif>
                                                        {{ $employee->fullname }}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Check In</label>
                                            <input type="datetime" class="form-control flatpickr-with-time"
                                                placeholder="Select Check In" name="check_in" required>
                                            @error('check_in')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Check Out</label>
                                            <input type="datetime" class="form-control flatpickr-with-time"
                                                placeholder="Select Check Out" name="check_out" required>
                                            @error('check_out')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Date</label>
                                            <input type="date" class="form-control flatpickr-no-config"
                                                placeholder="Select Check Out" name="date" required>
                                            @error('date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Status</label>
                                            <select name="status" id="status"
                                                class="form-select @error('status') is-invalid @enderror">
                                                <option value="" disabled selected>Select Status</option>
                                                <option value="present">Present</option>
                                                <option value="absent">Absent</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                    <a href="{{ route('departments.index') }}" class="btn btn-sm btn-info">Back to
                                        List</a>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
