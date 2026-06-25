<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\HomeController as GuestController;
use App\Http\Controllers\Customer\HomeController as CustomerController;
use App\Http\Controllers\Customer\TransactionController;
use App\Http\Controllers\Customer\ProfileController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\CostumeController as AdminCostume;
use App\Http\Controllers\Admin\DaftarCosController;

use App\Http\Controllers\CostumeController;


// --- RUTE PUBLIK ---
Route::get('/', [GuestController::class, 'index'])->name('guest.home');

// --- RUTE AUTHENTIKASI (Guest) ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTE AUTHENTICATED (User & Admin) ---
Route::middleware(['auth'])->group(function () {
    
    // User Panel
    Route::get('/home', [CustomerController::class, 'index'])->name('customer.home');
    Route::get('/costume/{id}', [AdminCostume::class, 'show'])->name('costume.show');
    
    // Profil & History
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::get('/history', [ProfileController::class, 'history'])->name('transaction.history');
    });

    // Transaksi User
    Route::prefix('transaction')->group(function () {
        Route::get('/checkout', [TransactionController::class, 'create'])->name('transaction.create');
        Route::post('/store', [TransactionController::class, 'store'])->name('transaction.store');
        Route::post('/payment/upload', [TransactionController::class, 'uploadBukti'])->name('payment.upload');
    });

    // --- RUTE ADMIN ---
    Route::middleware(['admin'])->prefix('admin')->group(function () {
    
        //     // Dashboard & Rental
        Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
        //     Route::patch('/rental/{id}', [RentalController::class, 'update'])->name('admin.rental.update');
        //     Route::get('/costumes', [CostumeController::class, 'index'])->name('costumes.index');
        //     Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        //     Route::get('/costumes', [CostumeController::class, 'index'])->name('costumes.index');

        //     // Manajemen Kostum
        //     Route::get('/costumes', [DaftarCosController::class, 'index'])->name('admin.costumes.index');
        //     Route::get('/costume/create', [AdminCostume::class, 'create'])->name('costumes.create');
        //     Route::post('/costume/store', [DaftarCosController::class, 'store'])->name('costumes.store');
        //     Route::patch('/costume/edit/{id}', [DaftarCosController::class, 'update'])->name('costumes.edit');
        //     Route::delete('/costume/delete/{id}', [DaftarCosController::class, 'destroy'])->name('costumes.destroy');
            

        // });

        // --- RUTE ADMIN ---
    // Pastikan middleware 'admin' sudah didaftarkan di Kernel.php Anda
    Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
        
        // Dashboard (URL: /admin/dashboard)
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
        
        // Costume (URL: /admin/costumes)
        Route::get('/costumes', [DaftarCosController::class, 'index'])->name('costumes.index');
        Route::get('/costume/create', [AdminCostume::class, 'create'])->name('costumes.create');
        Route::post('/costume/store', [DaftarCosController::class, 'store'])->name('costumes.store');
        Route::get('/costume/edit/{id}', [DaftarCosController::class, 'edit'])->name('costumes.edit');
        Route::patch('/costume/update/{id}', [DaftarCosController::class, 'update'])->name('costumes.update');
        Route::delete('/costume/delete/{id}', [DaftarCosController::class, 'destroy'])->name('costumes.destroy');
        Route::get('/costume/show/{id}', [DaftarCosController::class, 'show'])->name('costumes.show');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    });

        Route::get('/costumes', [DaftarCosController::class, 'index'])->name('costumes.index'); // Sesuaikan name ini
        Route::get('/costume/create', [AdminCostume::class, 'create'])->name('costumes.create');
        Route::post('/costume/store', [DaftarCosController::class, 'store'])->name('costumes.store');
        Route::get('/costume/edit/{id}', [DaftarCosController::class, 'edit'])->name('costumes.edit'); // Tambahkan method edit
        Route::patch('/costume/update/{id}', [DaftarCosController::class, 'update'])->name('costumes.update');
        Route::delete('/costume/delete/{id}', [DaftarCosController::class, 'destroy'])->name('costumes.destroy');
        // Di dalam group middleware admin
        Route::get('/costume/show/{id}', [DaftarCosController::class, 'show'])->name('costumes.show');
        Route::get('/costume/edit/{id}', [DaftarCosController::class, 'edit'])->name('costumes.edit');

        // Rental & Users
        Route::patch('/rental/{id}', [RentalController::class, 'update'])->name('admin.rental.update');
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    });
});