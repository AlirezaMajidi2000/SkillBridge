<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Company\DashboardController as CompanyDashboardController;
use App\Http\Controllers\Company\ProfileController as CompanyProfileController;
use App\Http\Controllers\Specialist\DashboardController as SpecialistDashboardController;
use App\Http\Controllers\Specialist\ProfileController as SpecialistProfileController;

Route::get('/', function () {
    return view('index');
});

Route::get('/view/profile', function () {
    return view('company.view_profile');
});

Route::get('/home', [LandingController::class, 'index']);

Route::get('/locations/provinces', [LocationController::class, 'provinces'])
    ->name('locations.provinces');

Route::get('/locations/provinces/{provinceId}/cities', [LocationController::class, 'cities'])
    ->name('locations.cities');

Route::get('/test-role/{role}', [UserController::class, 'fetchRole']);

Route::middleware(['auth', 'role:Admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/users', [AdminDashboardController::class, 'usersIndex'])
        ->name('admin.users');

    Route::get('/admin/roles', [AdminDashboardController::class, 'rolesIndex'])
        ->name('admin.roles');

    Route::get('/admin/reports', [AdminDashboardController::class, 'reportsIndex'])
        ->name('admin.reports');

    Route::get('/admin/settings', [AdminDashboardController::class, 'settingsIndex'])
        ->name('admin.settings');

    Route::get('/admin/profile', [AdminDashboardController::class, 'profileIndex'])
        ->name('admin.profile');

    Route::get('/admin/roles/data', [AdminDashboardController::class, 'getRoles'])
        ->name('admin.roles.data');

    Route::delete('/admin/roles/{role}', [AdminDashboardController::class, 'deleteRole'])
        ->name('admin.roles.destroy');

    Route::post('/admin/users', [AdminDashboardController::class, 'store'])
        ->name('admin.users.store');

    Route::put('/admin/users/{user}', [AdminDashboardController::class, 'update'])
        ->name('admin.users.update');

    Route::patch('/admin/users/{user}/status', [UserController::class, 'updateStatus'])
        ->name('admin.users.status');

    Route::delete('/admin/users/{user}', [AdminDashboardController::class, 'destroy'])
        ->name('admin.users.destroy');

    Route::post('/admin/permissions', [AdminDashboardController::class, 'addPermission'])
        ->name('admin.permissions.store');

    Route::post('/admin/roles', [AdminDashboardController::class, 'createRole'])
        ->name('admin.roles.store');

    Route::get('/admin/users/{user}/specialist-profile', [UserController::class, 'showSpecialistProfile'])
        ->name('admin.users.specialist-profile');

    Route::get('/admin/users/{user}/company-profile', [UserController::class, 'showCompanyProfile'])
        ->name('admin.users.company-profile');

    Route::put('/admin/profile', [UserController::class, 'updateProfile'])
        ->name('admin.profile.update');
});

Route::middleware(['auth', 'role:CompanyAdmin'])->group(function () {

    Route::middleware(['active'])->group(function () {

        Route::get('/company/dashboard', [CompanyDashboardController::class, 'index'])
            ->name('company.dashboard');

    });

    Route::post(
        '/company/interview-requests',
        [\App\Http\Controllers\Company\InterviewRequestController::class, 'store']
    )->middleware(['auth', 'role:CompanyAdmin', 'active'])
        ->name('company.interview-requests.store');

    Route::get('/company/step1', [CompanyProfileController::class, 'step1'])
        ->name('company.profile.step1');

    Route::post('/company/step1', [CompanyProfileController::class, 'saveStep1'])
        ->name('company.profile.step1.save');

    Route::get('/company/step2', [CompanyProfileController::class, 'step2'])
        ->name('company.profile.step2');

    Route::post('/company/step2', [CompanyProfileController::class, 'saveStep2'])
        ->name('company.profile.step2.save');

    Route::get('/company/step3', [CompanyProfileController::class, 'step3'])
        ->name('company.profile.step3');

    Route::post('/company/step3', [CompanyProfileController::class, 'saveStep3'])
        ->name('company.profile.step3.save');

    Route::get('/company/step4', [CompanyProfileController::class, 'step4'])
        ->name('company.profile.step4');

    Route::post('/company/step4', [CompanyProfileController::class, 'saveStep4'])
        ->name('company.profile.step4.save');
});

Route::middleware(['auth', 'role:Specialist'])->group(function () {

    Route::middleware(['active'])->group(function () {

        Route::get('/specialist/dashboard', [SpecialistDashboardController::class, 'index'])
            ->name('specialist.dashboard');

    });

    Route::get('/specialist/profile/step-1', [SpecialistProfileController::class, 'step1'])
        ->name('specialist.profile.step1');

    Route::post('/specialist/profile/step-1', [SpecialistProfileController::class, 'saveStep1'])
        ->name('specialist.profile.step1.save');

    Route::get('/specialist/profile/step-2', [SpecialistProfileController::class, 'step2'])
        ->name('specialist.profile.step2');

    Route::post('/specialist/profile/step-2', [SpecialistProfileController::class, 'saveStep2'])
        ->name('specialist.profile.step2.save');

    Route::get('/specialist/profile/step-3', [SpecialistProfileController::class, 'step3'])
        ->name('specialist.profile.step3');

    Route::post('/specialist/profile/step-3', [SpecialistProfileController::class, 'saveStep3'])
        ->name('specialist.profile.step3.save');
});

Route::middleware([
    'auth',
    'role:Admin|CompanyAdmin|Specialist',
    'active'
])->group(function () {

    Route::get('/admin/opportunities', [AdminDashboardController::class, 'opportunitiesIndex'])
        ->name('admin.opportunities');

    Route::get('/admin/applications', [AdminDashboardController::class, 'applicationsIndex'])
        ->name('admin.applications');

    Route::get('/admin/skills', [AdminDashboardController::class, 'skillsIndex'])
        ->name('admin.skills');

    Route::get('/admin/support', [AdminDashboardController::class, 'supportIndex'])
        ->name('admin.support');

    Route::get('/admin/notifications', [AdminDashboardController::class, 'notificationsIndex'])
        ->name('admin.notifications');
});
