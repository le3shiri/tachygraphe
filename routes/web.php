<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProspectController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\EquipmentController;

// ─── Public Website Routes ───────────────────────────────────────────────────
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/a-propos', [PublicController::class, 'about'])->name('about');
Route::get('/nos-services', [PublicController::class, 'services'])->name('services');
Route::get('/nos-equipements', [PublicController::class, 'equipment'])->name('equipment');
Route::get('/nos-agrements', [PublicController::class, 'accreditations'])->name('accreditations');
Route::get('/iso-17020', [PublicController::class, 'iso17020'])->name('iso17020');
Route::get('/galerie', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/actualites', [PublicController::class, 'blog'])->name('blog');
Route::get('/actualites/{slug}', [PublicController::class, 'blogPost'])->name('blog.post');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactStore'])->name('contact.store');
Route::get('/prendre-rendez-vous', [PublicController::class, 'appointment'])->name('appointment');
Route::post('/prendre-rendez-vous', [PublicController::class, 'appointmentStore'])->name('appointment.store');

// AJAX: vehicles by client
Route::get('/admin/clients/{client}/vehicles', [AppointmentController::class, 'vehiclesByClient'])
    ->name('admin.clients.vehicles')->middleware('auth');

// Breeze post-login redirect target
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

// ─── Admin Dashboard Routes ───────────────────────────────────────────────────
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    Route::resource('appointments', AppointmentController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('vehicles', VehicleController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('prospects', ProspectController::class);
    Route::resource('blog', BlogController::class);
    Route::resource('equipments', EquipmentController::class);

    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::patch('/contacts/{contact}/read', [ContactController::class, 'markRead'])->name('contacts.read');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
});

// ─── Auth Routes (Breeze) ─────────────────────────────────────────────────────
require __DIR__.'/auth.php';
