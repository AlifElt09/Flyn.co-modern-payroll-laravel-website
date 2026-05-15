<?php

use Illuminate\Support\Facades\Route;

use App\Models\Review;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    $companyLogos = \App\Models\CompanyLogo::latest()->get();
    $reviews = Review::with('user')->latest()->take(6)->get(); // Show some reviews on home
    return view('welcome', compact('reviews', 'companyLogos'));
})->name('home');

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    // Team Setup Routes
    Route::get('/team/setup', [\App\Http\Controllers\TeamController::class, 'setup'])->name('team.setup');
    Route::post('/team/create', [\App\Http\Controllers\TeamController::class, 'create'])->name('team.create');
    Route::post('/team/join', [\App\Http\Controllers\TeamController::class, 'join'])->name('team.join');

    // Dashboard (Protected by EnsureHasTeam)
    Route::middleware([\App\Http\Middleware\EnsureHasTeam::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/payroll', [DashboardController::class, 'payrollIndex'])->name('payroll.index');
        Route::get('/dashboard/attendance', [DashboardController::class, 'attendanceIndex'])->name('attendance.index');
        Route::get('/dashboard/leave', [DashboardController::class, 'leaveIndex'])->name('leave.index');
        Route::get('/dashboard/finance', [DashboardController::class, 'financeIndex'])->name('finance.index');
        Route::get('/dashboard/team', [DashboardController::class, 'teamIndex'])->name('team.index');
        Route::get('/dashboard/profile', [DashboardController::class, 'profileIndex'])->name('profile.index');

        Route::post('/dashboard/clock-in', [DashboardController::class, 'clockIn'])->name('dashboard.clock-in');
        Route::post('/dashboard/clock-out', [DashboardController::class, 'clockOut'])->name('dashboard.clock-out');
        Route::post('/dashboard/leave/request', [DashboardController::class, 'requestLeave'])->name('leave.request');
        Route::post('/dashboard/leave/process/{leaveRequest}/{action}', [DashboardController::class, 'processLeave'])->name('dashboard.leave.process');
        Route::post('/dashboard/budget/add', [DashboardController::class, 'addBudget'])->name('dashboard.budget.add');
        Route::post('/dashboard/payroll/request', [DashboardController::class, 'requestPayroll'])->name('dashboard.payroll.request');
        Route::post('/dashboard/payroll/process/{payrollRequest}/{action}', [DashboardController::class, 'processPayroll'])->name('dashboard.payroll.process');
        Route::post('/dashboard/finance/payroll-date', [DashboardController::class, 'updatePayrollDate'])->name('finance.payroll-date');
        Route::post('/dashboard/profile/update', [DashboardController::class, 'profileUpdate'])->name('dashboard.profile.update');
        Route::post('/dashboard/profile/avatar', [DashboardController::class, 'updateAvatar'])->name('dashboard.profile.avatar');
        Route::post('/dashboard/team/{member}/remove', [DashboardController::class, 'removeTeamMember'])->name('dashboard.team.remove');
        Route::post('/dashboard/team/reset-code', [\App\Http\Controllers\TeamController::class, 'resetCode'])->name('team.reset-code');
    });
});

require __DIR__.'/settings.php';

use App\Http\Controllers\Auth\SocialAuthController;

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [SocialAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialAuthController::class, 'callback']);
});
