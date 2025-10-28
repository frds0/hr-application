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
                        <h3>Presences</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Presences</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex">
                            <a href="{{ route('presences.create') }}" class="btn btn-primary mb-3 ms-2">New Precence</a>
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
                                    <th class="text-center">Check In</th>
                                    <th class="text-center">Check Out</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Status</th>
                                    @if (session('role') == 'HR')
                                        <th class="text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($presences as $presence)
                                    <tr>
                                        <td>{{ $presence->employee->fullname }}</td>
                                        <td class="text-center">{{ $presence->check_in }}</td>
                                        <td class="text-center">{{ $presence->check_out }}</td>
                                        <td class="text-center">{{ $presence->date }}</td>
                                        <td class="text-center">
                                            @if ($presence->status == 'present')
                                                <span class="badge text-bg-success">Present</span>
                                            @else
                                                <span class="badge text-bg-danger">Absent</span>
                                            @endif
                                        </td>
                                        @if (session('role') == 'HR')
                                            <td class="text-center">
                                                <a href="{{ route('presences.edit', $presence->id) }}"
                                                    class="btn btn-warning btn-sm mt-1">Edit</a>

                                                <form action="{{ route('presences.destroy', $presence->id) }}"
                                                    method="POST" style="display: inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-sm btn-danger mt-1"
                                                        onclick="return confirm('Delete Presence {{ $presence->employee->fullname }}?')">Delete</button>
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
