<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobLevelController;
use App\Http\Controllers\TimeDataController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CompanyInfoController;
use App\Http\Controllers\CustomGradeController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\EmployeeListController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\AttendanceDataController;
use App\Http\Controllers\LiveAttendanceController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/avatar', [ImageController::class, 'updateProfile'])->name('update.avatar');

    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity_log.index');

    Route::prefix('job-position')->group(function () {
        Route::get('/data', [JobPositionController::class, 'index'])->name('job_position.index');
        Route::post('/store', [JobPositionController::class, 'store'])->name('job_position.store');
        Route::put('/update/{id}', [JobPositionController::class, 'update'])->name('job_position.update');
        Route::delete('/delete/{id}', [JobPositionController::class, 'destroy'])->name('job_position.destroy');
        Route::get('/chart-data', [JobPositionController::class, 'chartData'])->name('job_position.chart_data');
    });

    Route::prefix('job-level')->group(function () {
        Route::get('/data', [JobLevelController::class, 'index'])->name('job_level.index');
        Route::post('/store', [JobLevelController::class, 'store'])->name('job_level.store');
        Route::put('/update/{id}', [JobLevelController::class, 'update'])->name('job_level.update');
        Route::delete('/delete/{id}', [JobLevelController::class, 'destroy'])->name('job_level.destroy');
        Route::patch('/job-level/{id}/toggle-status', [JobLevelController::class, 'toggleStatus'])->name('job_level.toggle_status');
    });

    Route::prefix('organization')->group(function () {
        Route::get('/data', [OrganizationController::class, 'index'])->name('organization.index');
        Route::post('/store', [OrganizationController::class, 'store'])->name('organization.store');
        Route::put('/update/{id}', [OrganizationController::class, 'update'])->name('organization.update');
        Route::delete('/delete/{id}', [OrganizationController::class, 'destroy'])->name('organization.destroy');
        Route::get('/chart-data', [OrganizationController::class, 'chartData'])->name('organization.chart_data');
        Route::patch('/{id}/toggle-status', [OrganizationController::class, 'toggleStatus'])->name('organization.toggle_status');
    });

    Route::prefix('custom-grade')->group(function () {
        Route::get('/', [CustomGradeController::class, 'index'])->name('custom-grade.index');

        // CRUD Grade
        Route::post('/grade/store', [CustomGradeController::class, 'storeGrade'])->name('custom-grade.grade.store');
        Route::put('/grade/{id}/update', [CustomGradeController::class, 'updateGrade'])->name('custom-grade.grade.update');
        Route::delete('/grade/{id}/delete', [CustomGradeController::class, 'deleteGrade'])->name('custom-grade.grade.delete');

        // CRUD Class
        Route::post('/class/store', [CustomGradeController::class, 'storeClass'])->name('custom-grade.class.store');
        Route::put('/class/{id}/update', [CustomGradeController::class, 'updateClass'])->name('custom-grade.class.update');
        Route::delete('/class/{id}/delete', [CustomGradeController::class, 'deleteClass'])->name('custom-grade.class.delete');
    });


    Route::prefix('company-info')->group(function () {
        Route::get('/', [CompanyInfoController::class, 'index'])->name('company_info.index');
        Route::post('/store', [CompanyInfoController::class, 'store'])->name('company_info.store');
        Route::put('/{id}/update', [CompanyInfoController::class, 'update'])->name('company_info.update');

        Route::post('/logo/upload', [CompanyInfoController::class, 'uploadLogo'])->name('company_info.upload_logo');

        Route::post('/tax-info/store', [CompanyInfoController::class, 'storeTaxInfo'])->name('tax_info.store');
        Route::put('/{id}/tax-info/update', [CompanyInfoController::class, 'updateTaxInfo'])->name('tax_info.update');

        Route::get('/api/provinces', [CompanyInfoController::class, 'provinces']);
        Route::get('/api/provinces/{provinceCode}/cities', [CompanyInfoController::class, 'cities']);
    });


    Route::prefix('attendance')->name('attendance.')->group(function () {

        Route::get('/', fn() => redirect()->route('attendance.schedule'));

        // Schedule
        Route::get('/schedule', [AttendanceController::class, 'schedule'])->name('schedule');
        Route::get('/schedule/create-single', fn() => 'Create Single')->name('schedule.createSingle');
        Route::get('/schedule/create-bulk', fn() => 'Create Bulk')->name('schedule.createBulk');

        // Shift
        Route::get('/shift', [AttendanceController::class, 'shift'])->name('shift');
        Route::get('/shift/create', [AttendanceController::class, 'createShift'])->name('shift.create');
        Route::post('/shift/store', [AttendanceController::class, 'storeShift'])->name('shift.store');
        Route::get('/shift/{shift}/edit', [AttendanceController::class, 'editShift'])->name('shift.edit');
        Route::put('/shift/{shift}', [AttendanceController::class, 'updateShift'])->name('shift.update');
        Route::delete('/shift/{shift}', [AttendanceController::class, 'deleteShift'])->name('shift.delete');
        Route::patch('/shift/{shift}/toggle-status', [AttendanceController::class, 'toggleStatus'])->name('shift.toggle_status');


        // Break
        Route::get('/break', [AttendanceController::class, 'break'])->name('break');
        Route::get('/break/create', fn() => 'Create Break')->name('break.create');
    });


    Route::prefix('time')->name('time.')->group(function () {
        // Attendance data
        Route::get('/attendance-data', [AttendanceDataController::class, 'index'])->name('attendance_data.index');
        Route::post('/attendance/update/{id}', [AttendanceDataController::class, 'update'])->name('attendance.update');
        Route::delete('/attendance/delete/{id}', [AttendanceDataController::class, 'destroy'])->name('attendance.destroy');
    });


    Route::prefix('employee-list')->group(function () {
        Route::get('/', [EmployeeListController::class, 'index'])->name('employee_list.index');
        Route::get('/data', [EmployeeListController::class, 'data'])->name('employee_list.data');
        Route::get('/create', [EmployeeListController::class, 'create'])->name('employee_list.create');
        Route::post('/store', [EmployeeListController::class, 'store'])->name('employee_list.store');
    });
    Route::get('/detail-employee/personal/{id}', [EmployeeListController::class, 'show'])->name('employee_list.personal-detail');
    Route::put('/detail-employee/personal/{id}/personal', [EmployeeListController::class, 'updatePersonal'])->name('employee.updatePersonal');
    Route::put('/detail-employee/personal/{id}/identity', [EmployeeListController::class, 'updateIdentity'])->name('employee.updateIdentity');

    Route::get('/detail-employee/employment/{id}', [EmployeeListController::class, 'showEmployment'])->name('employee_list.employment-detail');
    Route::put('/detail-employee/employment/{id}/employment', [EmployeeListController::class, 'updateEmployment'])->name('employee.updateEmployment');

    Route::get('/detail-employee/payroll/{id}', [EmployeeListController::class, 'showPayroll'])->name('employee_list.payroll-detail');
    Route::put('/detail-employee/payroll/{id}/bank-info', [EmployeeListController::class, 'updateBankInfo'])->name('employee.updateBankInfo');


    Route::prefix('live-attendance')->group(function () {
        Route::get('/', [LiveAttendanceController::class, 'index'])->name('live_attendance.index');
        Route::get('/data', [LiveAttendanceController::class, 'data'])->name('live_attendance.data');
        Route::get('/create', [LiveAttendanceController::class, 'create'])->name('live_attendance.create');
        Route::post('/store', [LiveAttendanceController::class, 'store'])->name('live_attendance.store');

        Route::get('/{id}/edit', [LiveAttendanceController::class, 'edit'])->name('live_attendance.edit');
        Route::post('/{id}/update', [LiveAttendanceController::class, 'update'])->name('live_attendance.update');

        Route::delete('/{id}', [LiveAttendanceController::class, 'destroy'])->name('live_attendance.destroy');

    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


require __DIR__ . '/auth.php';
