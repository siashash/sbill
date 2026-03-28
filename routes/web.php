<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyInformationController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleServiceJobController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\TechnicianAssignmentController;
use App\Http\Controllers\VehicleJobcardController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.login-select');
})->name('login');

Route::get('/test', function () {
    return "SBILL WORKING";
});

Route::view('/admin/login', 'auth.admin-login')->name('admin.login');
Route::view('/admin/register', 'auth.admin-register')->name('admin.register');
Route::view('/user/login', 'auth.user-login')->name('user.login');
Route::view('/user/register', 'auth.user-register')->name('user.register');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
Route::post('/admin/register', [AuthController::class, 'adminRegister'])->name('admin.register.submit');
Route::post('/user/login', [AuthController::class, 'userLogin'])->name('user.login.submit');
Route::post('/user/register', [AuthController::class, 'userRegister'])->name('user.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::redirect('/register', '/user/register');
Route::redirect('/login', '/');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/company-information', [CompanyInformationController::class, 'index'])->name('company-information.index');
    Route::post('/company-information', [CompanyInformationController::class, 'store'])->name('company-information.store');
    Route::get('/company-information/{companyInformation}/edit', [CompanyInformationController::class, 'edit'])->name('company-information.edit');
    Route::put('/company-information/{companyInformation}', [CompanyInformationController::class, 'update'])->name('company-information.update');
    Route::delete('/company-information/{companyInformation}', [CompanyInformationController::class, 'destroy'])->name('company-information.destroy');

    Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('sub_categories.index');
    Route::post('/sub-categories', [SubCategoryController::class, 'store'])->name('sub_categories.store');
    Route::get('/sub-categories/{sub_category}/edit', [SubCategoryController::class, 'edit'])->name('sub_categories.edit');
    Route::put('/sub-categories/{sub_category}', [SubCategoryController::class, 'update'])->name('sub_categories.update');
    Route::delete('/sub-categories/{sub_category}', [SubCategoryController::class, 'destroy'])->name('sub_categories.destroy');

    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::get('/units/{unit}/edit', [UnitController::class, 'edit'])->name('units.edit');
    Route::put('/units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');

    Route::get('/vehicle-service-jobs', [VehicleServiceJobController::class, 'index'])->name('vehicle_service_jobs.index');
    Route::post('/vehicle-service-jobs', [VehicleServiceJobController::class, 'store'])->name('vehicle_service_jobs.store');
    Route::get('/vehicle-service-jobs/{vehicle_service_job}/edit', [VehicleServiceJobController::class, 'edit'])->name('vehicle_service_jobs.edit');
    Route::put('/vehicle-service-jobs/{vehicle_service_job}', [VehicleServiceJobController::class, 'update'])->name('vehicle_service_jobs.update');
    Route::delete('/vehicle-service-jobs/{vehicle_service_job}', [VehicleServiceJobController::class, 'destroy'])->name('vehicle_service_jobs.destroy');

    Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
    Route::post('/technicians', [TechnicianController::class, 'store'])->name('technicians.store');
    Route::get('/technicians/{technician}/edit', [TechnicianController::class, 'edit'])->name('technicians.edit');
    Route::put('/technicians/{technician}', [TechnicianController::class, 'update'])->name('technicians.update');
    Route::delete('/technicians/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');

    Route::get('/vehicle-jobcards', [VehicleJobcardController::class, 'index'])->name('vehicle_jobcards.index');
    Route::post('/vehicle-jobcards', [VehicleJobcardController::class, 'store'])->name('vehicle_jobcards.store');
    Route::get('/vehicle-jobcards/{vehicle_jobcard}/edit', [VehicleJobcardController::class, 'edit'])->name('vehicle_jobcards.edit');
    Route::put('/vehicle-jobcards/{vehicle_jobcard}', [VehicleJobcardController::class, 'update'])->name('vehicle_jobcards.update');
    Route::delete('/vehicle-jobcards/{vehicle_jobcard}', [VehicleJobcardController::class, 'destroy'])->name('vehicle_jobcards.destroy');
    Route::get('/vehicle-jobcards/by-reg-no', [VehicleJobcardController::class, 'vehicleByRegNo'])->name('vehicle_jobcards.by-reg-no');

    Route::resource('vehicle-inspections', \App\Http\Controllers\VehicleInspectionController::class);
    Route::resource('technician-assignments', TechnicianAssignmentController::class);
    Route::get('/api/jobcards/{id}', [\App\Http\Controllers\VehicleInspectionController::class, 'getJobcardDetails'])->name('api.jobcards.details');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/ajax/categories/{category}/subcategories', [ProductController::class, 'subCategories'])
        ->name('products.subcategories');

});
