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
                        <h3>Create Employee</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/employees">Employees</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Employee</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('employees.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="" class="form-label">Fullname</label>
                                        <input type="text" class="form-control" name="fullname" required>
                                        @error('fullname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" name="phone_number" required>
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Address</label>
                                        <textarea class="form-control" name="address" rows="4"></textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Birth Date</label>
                                        <input type="date"
                                            class="form-control flatpickr-no-config @error('birth_date') is-invalid @enderror"
                                            value="{{ @old('birth_date') }}" name="birth_date" required
                                            placeholder="Select Date">
                                        @error('birth_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label for="" class="form-label">Hire Date</label>
                                        <input type="date"
                                            class="form-control flatpickr-no-config @error('hire_date') is-invalid @enderror"
                                            value="{{ @old('hire_date') }}" name="hire_date" required
                                            placeholder="Select Date">
                                        @error('hire_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Departments</label>
                                        <select name="department_id"
                                            class="form-select @error('department_id') is-invalid @enderror">
                                            <option value="" selected disabled>Select an Department</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach

                                        </select>
                                        @error('department_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Roles</label>
                                        <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                                            <option value="" selected disabled>Select an Role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->title }}</option>
                                            @endforeach

                                        </select>
                                        @error('role_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Status</label>
                                        <select name="status" id="status"
                                            class="form-select @error('status') is-invalid @enderror">
                                            <option value="" selected disabled>Select Status</option>
                                            <option value="active">Active</option>
                                            <option value="non_active">Non Active</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Salary</label>
                                        <input type="number"
                                            class="form-control @error('status') is-invalid @enderror remove-arrow"
                                            name="salary" required>
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-info">Back to List</a>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
