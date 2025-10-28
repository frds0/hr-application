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
                        <h3>Leave Requests</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Leave Requests</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex">
                            <a href="{{ route('leave_requests.create') }}" class="btn btn-primary mb-3 ms-2">New Leave
                                Request</a>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th class="text-center">Fullname</th>
                                    <th class="text-center">Leave Type</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">End Date</th>
                                    <th class="text-center">Status</th>
                                    @if (session('role') == 'HR')
                                        <th class="text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leave_requests as $lr)
                                    <tr>
                                        <td>{{ $lr->employee->fullname }}</td>
                                        <td>{{ $lr->leave_type }}</td>
                                        <td class="text-center">{{ $lr->start_date }}</td>
                                        <td class="text-center">{{ $lr->end_date }}</td>
                                        <td class="text-center">
                                            @if ($lr->status == 'pending')
                                                <span class="badge text-bg-warning">Pending</span>
                                            @elseif ($lr->status == 'accept')
                                                <span class="badge text-bg-success">Accept</span>
                                            @else
                                                <span class="badge text-bg-danger">Reject</span>
                                            @endif
                                        </td>
                                        @if (session('role') == 'HR')
                                            <td class="text-center">
                                                @if ($lr->status == 'pending')
                                                    <a href="{{ route('leave_requests.accept', $lr->id) }}"
                                                        class="btn btn-success btn-sm mt-1">Accept</a>
                                                    <a href="{{ route('leave_requests.reject', $lr->id) }}"
                                                        class="btn btn-danger btn-sm mt-1">Reject</a>
                                                @else
                                                    <a href="{{ route('leave_requests.pending', $lr->id) }}"
                                                        class="btn btn-warning btn-sm mt-1">Mark as Pending</a>
                                                @endif

                                                <a href="{{ route('leave_requests.edit', $lr->id) }}"
                                                    class="btn btn-warning btn-sm mt-1">Edit</a>

                                                <form action="{{ route('leave_requests.destroy', $lr->id) }}"
                                                    method="POST" style="display: inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-sm btn-danger mt-1"
                                                        onclick="return confirm('Delete Request Leave {{ $lr->employee->fullname }}?')">Delete</button>
                                                </form>
                                            </td>
                                        @endif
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
