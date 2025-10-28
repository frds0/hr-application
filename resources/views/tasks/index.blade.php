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
                        <h3>Tasks</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Tasks</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    {{-- <div class="card-header">
                        <h5 class="card-title">
                            Simple Datatable
                        </h5>
                    </div> --}}
                    <div class="card-body">
                        <div class="d-flex">
                            @if (session('role') == 'HR')
                                <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3 ms-2">New Tasks</a>
                            @endif
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th class="text-center">Title</th>
                                    {{-- <th>Description</th> --}}
                                    <th class="text-center">Assign To</th>
                                    <th class="text-center">Due Date</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tasks as $task)
                                    <tr>
                                        <td>{{ $task->title }}</td>
                                        {{-- <td>{{ $task->description }}</td> --}}
                                        <td>{{ $task->employee->fullname }}</td>
                                        <td>{{ $task->due_date }}</td>
                                        <td class="text-center">
                                            @if ($task->status == 'Done')
                                                <span class="badge bg-success">{{ $task->status }}</span>
                                            @else
                                                <span class="badge bg-warning">{{ $task->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('tasks.show', $task->id) }}"
                                                class="btn btn-info btn-sm mt-1">View</a>

                                            @if ($task->status == 'Pending')
                                                <a href="{{ route('tasks.done', $task->id) }}"
                                                    class="btn btn-success btn-sm mt-1">Mark as Done</a>
                                            @else
                                                <a href="{{ route('tasks.pending', $task->id) }}"
                                                    class="btn btn-warning btn-sm mt-1">Mark as Pending</a>
                                            @endif

                                            @if (session('role') == 'HR')
                                                <a href="{{ route('tasks.edit', $task->id) }}"
                                                    class="btn btn-warning btn-sm mt-1">Edit</a>
                                                {{-- Buat delete menjadi alert --}}
                                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                                    style="display: inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-sm btn-danger mt-1"
                                                        onclick="return confirm('Delete Task {{ $task->title }}?')">Delete</button>
                                                </form>
                                            @endif
                                        </td>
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
