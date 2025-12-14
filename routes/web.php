<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductListController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\AdoptPetsController;
use App\Http\Controllers\VetController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\PetHealthRecordController;
use App\Http\Controllers\OrderController;

// Admin
use App\Http\Controllers\AdminVetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShelterPetController;
use App\Http\Controllers\UserAdoptionController;

// -------------------- PUBLIC ROUTES --------------------

// Home Page
Route::get('/', function () {
    $vets = \App\Models\Vet::all();
    $pets = collect();
    $appointments = collect();

    if (Auth::check()) {
        $pets = Auth::user()->pets;
        $appointments = Auth::user()->appointments()->with(['pet', 'vet'])->get();
    }

    return view('user.index', compact('vets', 'pets', 'appointments'));
})->name('user.index');

// Auth / Registration
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/login', [UserController::class, 'showLogin'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');

// Static Pages
Route::get('/contact-us', [ContactController::class, 'showContactForm'])->name('user.contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('user.contact.store');
Route::get('/about-us', fn() => view('user.aboutus'))->name('user.aboutus');
Route::get('/faqs', fn() => view('user.faqs'))->name('user.faqs');

// Products
Route::get('/products', [ProductListController::class, 'index'])->name('user.products');
Route::get('/products/{id}', [ProductListController::class, 'show'])->name('user.product.show');

// Public Pet & Vet routes
Route::get('/pets/adoption/{id}', fn() => view('user.pet-adoption'))->name('user.pet.adoption');
Route::get('/vets/booking/{id}', fn() => view('user.vet-booking'))->name('user.vet.booking');
Route::get('/shelters', fn() => view('shelters.index'))->name('shelters.index');
Route::get('/veterinarian', fn() => view('veterinarian.index'))->name('veterinarian.index');

// Shelter pets listing
Route::get('/adoptablepets', [ShelterPetController::class, 'index'])->name('shelters.adoptablepets.index');


// -------------------- AUTHENTICATED USER ROUTES --------------------
Route::middleware(['auth'])->group(function () {

    // -------------------- DASHBOARD / PROFILE --------------------
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/user/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // -------------------- USER ORDERS --------------------
    Route::get('/user/orders', [UserController::class, 'orders'])->name('user.orders');
    Route::get('/user/orders/{order}', [OrderController::class, 'showOrder'])->name('user.order.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/place-order', [OrderController::class, 'store'])->name('order.store');

    // -------------------- PET ROUTES --------------------
    Route::get('user/pets/{pet}', [PetHealthRecordController::class, 'show'])->name('user.pets.show');

    Route::post('user/pets/{pet}/health-records', [PetHealthRecordController::class, 'store'])->name('health_records.store');
    Route::get('user/pets/{pet}/health-records/{record}/edit', [PetHealthRecordController::class, 'edit'])->name('health_records.edit');
    Route::put('user/pets/{pet}/health-records/{record}', [PetHealthRecordController::class, 'update'])->name('health_records.update');
    Route::delete('user/pets/{pet}/health-records/{record}', [PetHealthRecordController::class, 'destroy'])->name('health_records.destroy');

    // -------------------- PET ADOPTION REQUESTS --------------------
    Route::get('/shelter/adoptions', [AdoptionRequestController::class, 'index'])->name('adoptions.index');
    Route::get('/shelter/adopt/{pet}', [AdoptionRequestController::class, 'create'])->name('adoptions.create');
    Route::post('/shelter/adopt', [AdoptionRequestController::class, 'store'])->name('adoptions.store');
    Route::get('/shelter/adoptions/{adoption}/edit', [AdoptionRequestController::class, 'edit'])->name('adoptions.edit');
    Route::put('/shelter/adoptions/{adoption}', [AdoptionRequestController::class, 'update'])->name('adoptions.update');
    Route::delete('/shelter/adoptions/{adoption}', [AdoptionRequestController::class, 'destroy'])->name('adoptions.destroy');

    Route::get('/user/adoption-requests', [UserController::class, 'adoptionRequests'])->name('user.adoptions');
    Route::put('/user/adoptions/{id}/update-status', [UserAdoptionController::class, 'updateStatus'])->name('adoptions.updateStatus');

    // -------------------- APPOINTMENTS --------------------
    Route::get('/user/appointments', [AppointmentController::class, 'userIndex'])->name('user.appointments');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // -------------------- CART / WISHLIST / SETTINGS --------------------
    Route::get('/user/cart', fn() => view('user.cart'))->name('user.cart');
    Route::get('/user/wishlist', fn() => view('user.wishlist'))->name('user.wishlist');
    Route::get('/user/settings', fn() => view('user.settings'))->name('user.settings');
    Route::get('/user/notifications', fn() => view('user.notifications'))->name('user.notifications');

    // -------------------- CART ACTIONS --------------------
    Route::post('/cart/add', [ProductListController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [ProductListController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/delete', [ProductListController::class, 'deleteFromCart'])->name('cart.delete');

    // -------------------- OTHER ACTIONS --------------------
    Route::post('/user/notifications/mark-read/{id}', fn() => redirect()->back())->name('user.notifications.mark-read');
    Route::post('/vets/booking/submit', fn() => redirect()->back()->with('success', 'Vet appointment booked successfully'))->name('user.vet.booking.submit');

    Route::get('/adopt-pets', [AdoptPetsController::class, 'index'])->name('user.adopt-pets');
});

// -------------------- ADMIN ROUTES --------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => session()->has('admin_logged_in') && session('admin_logged_in') ? view('admin.index') : redirect('/login'))->name('index');

    // Categories
    Route::resource('categories', CategoryController::class)->names('categories');

    // Feedback
    Route::get('/feedback', [ContactController::class, 'index'])->name('feedback');
    Route::delete('/feedback/{id}', [ContactController::class, 'destroy'])->name('feedback.destroy');

    // Products
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // Vets
    Route::get('/vets', [AdminVetController::class, 'index'])->name('vets');
    Route::delete('/vets/{id}', [AdminVetController::class, 'destroy'])->name('vets.destroy');
    Route::put('/vets/{id}/status', [AdminVetController::class, 'updateStatus'])->name('vets.updateStatus');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/accept', [OrderController::class, 'accept'])->name('orders.accept');
    Route::post('/orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'adminIndex'])->name('appointments.index');
});

// -------------------- PET MANAGEMENT --------------------
Route::prefix('pets')->name('pets.')->group(function () {
    Route::get('/create', [PetController::class, 'create'])->name('create');
    Route::post('/', [PetController::class, 'store'])->name('store');
    Route::get('/{pet}/edit', [PetController::class, 'edit'])->name('edit');
    Route::put('/{pet}', [PetController::class, 'update'])->name('update');
    Route::delete('/{pet}', [PetController::class, 'destroy'])->name('destroy');
});

// -------------------- VET MANAGEMENT --------------------
Route::prefix('vets')->name('vets.')->group(function () {
    Route::get('/', [VetController::class, 'index'])->name('index');
    Route::get('/create', [VetController::class, 'create'])->name('create');
    Route::post('/', [VetController::class, 'store'])->name('store');
    Route::get('/{vet}/edit', [VetController::class, 'edit'])->name('edit');
    Route::put('/{vet}', [VetController::class, 'update'])->name('update');
    Route::delete('/{vet}', [VetController::class, 'destroy'])->name('destroy');
});

// -------------------- VET PORTAL ROUTES --------------------
Route::prefix('vet-portal')->name('vet.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => view('veterinarian.index'))->name('dashboard');
    Route::get('/appointments', [VetController::class, 'showAppointments'])->name('appointments.index');
    Route::post('/appointments/{appointment}/status', [VetController::class, 'updateAppointmentStatus'])->name('appointments.status');

    // Vet view pet history
    Route::get('/pets/{pet}/history', [PetHealthRecordController::class, 'vetView'])->name('pets.history');
});
