<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HospitalProfileController;
use App\Http\Controllers\Admin\PolyclinicController as AdminPolyclinicController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AppointmentController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\DoctorController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PolyclinicController;
use App\Http\Controllers\Public\ProfileController as PublicProfileController;
use App\Http\Controllers\Public\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [PublicProfileController::class, 'index'])->name('profile');
Route::get('/pelayanan', [PolyclinicController::class, 'index'])->name('polyclinics.index');
Route::get('/pelayanan/{polyclinic:slug}', [PolyclinicController::class, 'show'])->name('polyclinics.show');
Route::get('/dokter', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/dokter/{doctor:slug}', [DoctorController::class, 'show'])->name('doctors.show');
Route::get('/jadwal-dokter', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/janji-temu', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/janji-temu', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/janji-temu/berhasil/{appointment}', [AppointmentController::class, 'success'])->name('appointments.success');
Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('polyclinics', AdminPolyclinicController::class);
        Route::resource('doctors', AdminDoctorController::class);
        Route::resource('schedules', AdminScheduleController::class);
        Route::resource('articles', AdminArticleController::class);
        Route::resource('galleries', AdminGalleryController::class);
        Route::resource('users', UserController::class);
        Route::get('appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
        Route::patch('appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.status');
        Route::get('hospital-profile', [HospitalProfileController::class, 'edit'])->name('hospital-profile.edit');
        Route::put('hospital-profile', [HospitalProfileController::class, 'update'])->name('hospital-profile.update');
    });
});

require __DIR__.'/auth.php';
