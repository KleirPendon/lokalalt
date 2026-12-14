<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SkillController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest-Only Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/auth/select/{role}', [AuthController::class, 'selectRole'])
        ->whereIn('role', ['miner', 'admin'])
        ->name('auth.select');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Requires Login - Regular Users / Residents / Miners)
Route::middleware(['auth'])->group(function () {

    // Dashboard Entry Point
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Member Profile Update (from Dashboard Modal)
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Skills & Registry Routes
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
    Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
    Route::get('/registry', [SkillController::class, 'registry'])->name('registry');

    // Opportunities Management & Application
    Route::get('/opportunities', [SkillController::class, 'opportunities'])->name('opportunities');
    Route::post('/opportunities', [SkillController::class, 'storeOpportunity'])->name('opportunities.store');
    Route::delete('/opportunities/{id}', [SkillController::class, 'destroyOpportunity'])->name('opportunities.destroy');
    Route::post('/opportunities/{id}/apply', [SkillController::class, 'applyOpportunity'])->name('opportunities.apply');

    // Contact & Inquiries Routes
    Route::get('/contact', [SkillController::class, 'contact'])->name('contact');
    Route::post('/contact', [SkillController::class, 'storeContact'])->name('contact.store');

    // Notifications & SMS Broadcast Routes
    Route::get('/notifications', [SkillController::class, 'notifications'])->name('notifications');
    Route::post('/send-sms', [SkillController::class, 'sendSmsAlert'])->name('sms.send');
    Route::delete('/notifications/{id}', [SkillController::class, 'destroyNotification'])->name('notifications.destroy');
});

// Protected Admin Routes (Requires Authentication AND Admin Role)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/inquiries', [SkillController::class, 'adminInquiries'])->name('admin.inquiries.index');
    Route::get('/admin/applications', [SkillController::class, 'adminApplications'])->name('admin.applications.index');
    Route::post('/admin/applications/{id}/status', [SkillController::class, 'updateApplicationStatus'])->name('admin.applications.status');
    Route::get('/admin/export/csv', [SkillController::class, 'exportCsv'])->name('admin.export.csv');
    Route::get('/admin/reports', [SkillController::class, 'reportsIndex'])->name('admin.reports');
});