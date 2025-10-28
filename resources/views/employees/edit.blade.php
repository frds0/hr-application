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
                        <h3>Edit Employee</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/employees">Employees</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Employee</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="" class="form-label">Fullname</label>
                                        <input type="text" class="form-control" name="fullname"
                                            value="{{ $employee->fullname }}" required>
                                        @error('fullname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $employee->email }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" name="phone_number"
                                            value="{{ $employee->phone_number }}" required>
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Address</label>
                                        <textarea class="form-control" name="address" rows="4">{{ $employee->address }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Birth Date</label>
                                        <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                            value="{{ @old('birth_date', $employee->birth_date) }}" name="birth_date"
                                            required>
                                        @error('birth_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label for="" class="form-label">Hire Date</label>
                                        <input type="date" class="form-control @error('hire_date') is-invalid @enderror"
                                            value="{{ @old('hire_date', $employee->hire_date) }}" name="hire_date"
                                            required>
                                        @error('hire_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Departments</label>
                                        <select name="department_id"
                                            class="form-select @error('department_id') is-invalid @enderror">
                                            <option value="" disabled>Select an Department</option>
                                            @foreach ($departments as $departement)
                                                <option value="{{ $departement->id }}"
                                                    @if (old('department_id', $employee->department_id == $departement->id)) selected @endif>
                                                    {{ $departement->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                        @error('department_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Roles</label>
                                        <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                                            <option value="" disabled>Select an Role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    @if (old('role_id', $employee->role_id == $role->id)) selected @endif>{{ $role->title }}
                                                </option>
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
                                            <option value="" disabled>Select Status</option>
                                            <option value="active" @if (old('active', $employee->status == 'active')) selected @endif>Active
                                            </option>
                                            <option value="non_active" @if (old('non_active', $employee->status == 'non_active')) selected @endif>Non
                                                Active</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Salary</label>
                                        <input type="text" class="form-control" name="salary"
                                            value="{{ $employee->salary }}" required>
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <a href="{{ route('employees.index') }}" class="btn btn-info">Back to List</a>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
