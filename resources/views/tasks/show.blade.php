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
                        <h3>Detail Task</h3>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="/">Tasks</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detail</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="" class="fw-bold">Title</label>
                            <p>{{ $task->title }}</p>
                        </div>


                        <div class="mb-3">
                            <label for="" class="fw-bold">Assigned To</label>
                            <p>{{ $task->employee->fullname }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Due Date</label>
                            <p>{{ \Carbon\Carbon::parse($task->due_date)->format('d F Y') }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Status</label>
                            <p>{{ $task->status }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="" class="fw-bold">Description</label>
                            <p>{{ $task->description }}</p>
                        </div>

                        <a href="{{ route('tasks.index') }}" class="btn btn-info">Back to List</a>
                    </div>
                </div>

            </section>
        </div>
    </div>
@endsection
