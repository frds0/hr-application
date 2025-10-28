<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::get('/dashboard/data_presence', [DashboardController::class, 'data_presence'])->name('data_presence')->middleware(['role:HR,Developer,Sales,Multimedia Design']);

    // DEPARTMENTS
    Route::resource('/departments', DepartmentController::class)->middleware(['role:HR']);

    // EMPLOYEE
    Route::resource('/employees', EmployeeController::class)->middleware(['role:HR']);

    // ROLE
    Route::resource('/roles', RoleController::class)->middleware(['role:HR']);

    // TASKS
    Route::resource('/tasks', TaskController::class)->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::get('tasks/done/{id}', [TaskController::class, 'done'])->name('tasks.done')->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::get('tasks/pending/{id}', [TaskController::class, 'pending'])->name('tasks.pending')->middleware(['role:HR,Developer,Sales,Multimedia Design']);

    // PRESENCES
    Route::resource('/presences', PresenceController::class)->middleware(['role:HR,Developer,Sales,Multimedia Design']);

    // PAYROLLS
    Route::resource('/payrolls', PayrollController::class)->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::get('payrolls/salary_slip/{id}', [PayrollController::class, 'salary_slip'])->name('payrolls.salary_slip')->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::post('payrolls/print_payroll/{id}', [PayrollController::class, 'print_payroll'])->name('payrolls.print_payroll')->middleware(['role:HR,Developer,Sales,Multimedia Design']);

    // LEAVE REQUESTS
    Route::resource('/leave_requests', LeaveRequestController::class)->middleware(['role:HR,Developer,Sales,Multimedia Design']);
    Route::get('leave_requests/accept/{id}', [LeaveRequestController::class, 'accept'])->name('leave_requests.accept')->middleware(['role:HR']);
    Route::get('leave_requests/reject/{id}', [LeaveRequestController::class, 'reject'])->name('leave_requests.reject')->middleware(['role:HR']);
    Route::get('leave_requests/pending/{id}', [LeaveRequestController::class, 'pending'])->name('leave_requests.pending')->middleware(['role:HR']);
});

// Dashboard Breeze
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
