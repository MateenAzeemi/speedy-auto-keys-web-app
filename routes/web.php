<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ComingSoonController;
use App\Http\Controllers\ProgrammingTypeController;
use App\Http\Controllers\WebsiteCheckController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailSubscriptionController;
use App\Http\Controllers\LocksmithAuthController;
use App\Http\Controllers\LocksmithController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Middleware\ComingSoonMiddleware;

Route::get('/delete-page', [ComingSoonController::class, 'delete_page'])->name('delete-page');

Route::get('/', [ComingSoonController::class, 'index'])->name('comingsoon');
Route::get('/support', [ComingSoonController::class, 'support'])->name('support');
// Route::get('/', function () {
//     return view('content.landing-page.coming-soon');
// })->name('comingsoon');

Route::middleware([ComingSoonMiddleware::class])->group(function () {
  Route::get('/a', function () {
    return view('content.landing-page.landingpage');
  })->name('landingPage');

  Route::get('/about', function () {
    return view('content.about.about-us');
  })->name('aboutUs');

  Route::get('/team', function () {
    return view('content.about.our-team');
  })->name('our-team');

  Route::get('/services', function () {
    return view('content.services.all-services');
  })->name('services');

  Route::get('/key-service', function () {
    return view('content.services.key-search');
  })->name('key-search');

  Route::get('/appointment-booking', function () {
    return view('content.services.appointment-booking');
  })->name('appointment-booking');

  Route::get('/service-workflow', function () {
    return view('content.services.service-workflow');
  })->name('service-workflow');

  Route::get('/contact', function () {
    return view('content.contact.contact-us');
  })->name('contact');

  // Public Routes (Login & Registration)
  Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
});
Route::get('/locksmith/login', [LocksmithAuthController::class, 'showLocksmithLoginForm'])->name('locksmith.login');

Route::get('/locksmith/welcome', [LocksmithController::class, 'showWelcomePage'])->name('locksmith.welcome');
Route::get('/locksmith/register', [LocksmithController::class, 'showRegistrationForm'])->name('locksmith.register.form');
Route::post('/locksmith/register', [LocksmithController::class, 'register'])->name('locksmith.register');
Route::post('/save-email', [EmailSubscriptionController::class, 'store'])->name('save-email');

Route::post('/check-website-url', [WebsiteCheckController::class, 'check']);


Route::group(['middleware' => 'web'], function () {
  //Admin Login
  Route::post('/admin/login', [AdminAuthController::class, 'login']);

  Route::get('/unauthorized', function () {
    return view('errors.unauthorized');
  })->name('unauthorized');

  //Locksmith Login and Logout
  Route::post('/locksmith/login', [LocksmithAuthController::class, 'locksmithLogin']);

  // Fallback route for default login
  Route::get('/login', function () {
    return redirect()->route('unauthorized');
  })->name('login');

  Route::post('/locksmith/logout', [LocksmithAuthController::class, 'logout'])->name('locksmith.logout');
  Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

  Route::middleware(['auth:admin'])->group(function () {
    //Admin dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard-analytics');

    //Customer Management
    Route::get('/admin/customers/view-customers', [AdminController::class, 'users'])->name('admin.customers.view');
    Route::get('/admin/customers/create-customers', [AdminController::class, 'create'])->name('admin.customers.create');
    Route::post('/admin/customers/store-customers', [AdminController::class, 'store'])->name('admin.customers.store');
    Route::get('/admin/customers/{id}/edit-customers', [AdminController::class, 'edit'])->name('admin.customers.edit');
    Route::post('/admin/customers/{id}/update-customers', [AdminController::class, 'update'])->name('admin.customers.update');
    Route::delete('/admin/customers/{id}', [AdminController::class, 'destroy'])->name('admin.customers.delete');

    Route::get('/admin/suppliers', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/admin/suppliers/create', [SupplierController::class, 'create'])->name('supplier.create');
    Route::post('/admin/suppliers/create', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/admin/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
    Route::put('/admin/suppliers/{supplier}/update', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/admin/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    

    //LockSmith Management
    Route::get('/admin/locksmith/view-locksmith', [AdminController::class, 'locksmith'])->name('admin.locksmith.view');
    Route::post('/admin/locksmith/update-deposit', [AdminController::class, 'updateDeposit'])->name('admin.locksmith.deposit');
    Route::post('/admin/locksmith/{id}/approve', [AdminController::class, 'approveLocksmith'])->name('admin.locksmith.approve');
    Route::get('/admin/locksmith/{id}/edit-locksmith', [AdminController::class, 'editLocksmith'])->name('admin.locksmith.edit');
    Route::post('/admin/locksmith/{id}/update-locksmith', [AdminController::class, 'updateLocksmith'])->name('admin.locksmith.update');
    Route::delete('/admin/locksmith/{id}', [AdminController::class, 'destroyLocksmith'])->name('admin.locksmith.delete');
    Route::get('/admin/locksmith/{id}/profile', [AdminController::class, 'showLocksmithProfile'])->name('admin.locksmith.show');
    Route::get('/admin/locksmith/profile/{id}/edit', [AdminController::class, 'editProfile'])->name('admin.locksmith.profile.edit');
    Route::post('/admin/locksmith/profile/{id}/update', [AdminController::class, 'updateProfile'])->name('admin.locksmith.profile.update');


    //Orders Management
    Route::get('/admin/orders/view-orders', [OrderController::class, 'index'])->name('admin.orders.view');
    Route::get('/admin/orders/view-orders/{id}/details', [OrderController::class, 'show'])->name('admin.orders.detail');
    Route::post('/admin/orders/{id}/assign', [OrderController::class, 'assignLocksmith'])->name('admin.orders.assign');
    Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update');
    Route::delete('/admin/orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.delete');

    //Prodcuts Managemenet
    Route::get('/admin/products/view-products', [ProductController::class, 'index'])->name('admin.products.view');
    Route::get('/admin/products/create-products', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/admin/products/{id}/update', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.delete');
    Route::post('/admin/products/import', [ProductController::class, 'import'])->name('admin.products.import');
    Route::post('/admin/products/export', [ProductController::class, 'export'])->name('admin.products.export');
    Route::get('/admin/products/duplicate/{id}', [ProductController::class, 'duplicate'])->name('admin.products.duplicate');
    Route::post('/admin/products/bulk-update-prices', [ProductController::class, 'bulkUpdatePrices'])->name('admin.products.bulk-update-prices');
        Route::post('/admin/products/bulk-update-prices2', [ProductController::class, 'bulkUpdatePrices2'])->name('admin.products.bulk-update-prices2');
    Route::post('/admin/products/sales-tax', [ProductController::class, 'updateSalesTax'])->name('admin.products.sales_tax');


    Route::get('/admin/shippings/view-shipping-options', [App\Http\Controllers\Admin\ShippingController::class, 'index'])->name('admin.shippings.view');
    Route::get('/admin/shippings/create-shipping-options', [App\Http\Controllers\Admin\ShippingController::class, 'create'])->name('admin.shippings.create');
    Route::post('/admin/shippings/store', [App\Http\Controllers\Admin\ShippingController::class, 'store'])->name('admin.shippings.store');
    Route::get('/admin/shippings/{shipping}/edit-shipping-options', [App\Http\Controllers\Admin\ShippingController::class, 'edit'])->name('admin.shippings.edit');
    Route::put('/admin/shippings/{shipping}', [App\Http\Controllers\Admin\ShippingController::class, 'update'])->name('admin.shippings.update');
    Route::delete('/admin/shippings/{shipping}', [App\Http\Controllers\Admin\ShippingController::class, 'destroy'])->name('admin.shippings.delete');

    Route::get('/admin/programming-types/view-programming-types', [ProgrammingTypeController::class, 'index'])->name('admin.programming-types.view');
    Route::get('/admin/programming-types/create-programming-type', [ProgrammingTypeController::class, 'create'])->name('admin.programming-types.create');
    Route::post('/admin/programming-types/store', [ProgrammingTypeController::class, 'store'])->name('admin.programming-types.store');
    Route::get('/admin/programming-types/{programmingType}/edit-programming-type', [ProgrammingTypeController::class, 'edit'])->name('admin.programming-types.edit');
    Route::put('/admin/programming-types/{programmingType}/update', [ProgrammingTypeController::class, 'update'])->name('admin.programming-types.update');
    Route::delete('/admin/programming-types/{id}', [ProgrammingTypeController::class, 'destroy'])->name('admin.programming-types.delete');


    Route::get('/admin/payouts', [PayoutController::class, 'adminPayouts'])->name('admin.payouts.permissions');
    Route::post('/admin/payout/approve/{id}', [PayoutController::class, 'approvePayout'])->name('admin.payout.approve');
    Route::post('/admin/payouts/{id}/reject', [PayoutController::class, 'reject'])->name('admin.payout.reject');
  });

  Route::get('/locksmith/profile/create', [LocksmithController::class, 'create'])->name('locksmith.profile.create');
  Route::post('/locksmith/profile/store', [LocksmithController::class, 'store'])->name('locksmith.profile.store');

  Route::middleware(['auth:locksmith'])->group(function () {
    Route::get('/locksmith/account-deactivation', [LocksmithController::class, 'showDeactivateForm'])->name('locksmith.account.deactivate');
    Route::post('/locksmith/deactivate', [LocksmithController::class, 'deactivateAccount'])->name('locksmith.deactivate');
    // Locksmith Dashboard
    Route::get('/locksmith/dashboard', [LocksmithController::class, 'index'])->name('locksmith.dashboard');
    Route::get('/locksmith/profile', [LocksmithController::class, 'profile'])->name('locksmith.profile.view');
    Route::get('/locksmith/profile/edit/{id}', [LocksmithController::class, 'editProfile'])->name('locksmith.profile.edit');
    Route::post('/locksmith/{id}/update-locksmith', [LocksmithController::class, 'updatePassword'])->name('locksmith.update.password');

    Route::get('/locksmith/change-password', [LocksmithController::class, 'showChangePasswordForm'])->name('locksmith.change-password');
    Route::post('/locksmith/update-password', [LocksmithController::class, 'updatePassword'])->name('locksmith.update-password');


    //Orders Management
    Route::get('/locksmith/orders/view-orders', [OrderController::class, 'index'])->name('locksmith.orders.view');
    Route::get('/locksmith/orders/view-orders/{id}/details', [OrderController::class, 'show'])->name('locksmith.orders.detail');
    Route::post('/locksmith/orders/{id}/assign', [OrderController::class, 'assignLocksmith'])->name('locksmith.orders.assign');
    Route::post('/locksmith/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('locksmith.orders.update');
    Route::delete('/locksmith/orders/{id}', [OrderController::class, 'destroy'])->name('locksmith.orders.delete');



    Route::get('/locksmith/appointments', [AppointmentController::class, 'locksmithAppointments'])->name('locksmith.appointments.view');

    Route::patch('/appointments/{appointment}/update-status', [AppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');

    Route::get('/locksmith/transactions', [LocksmithController::class, 'transactions'])->name('locksmith.transaction.history');
    Route::post('/locksmith/payout/request', [PayoutController::class, 'requestPayout'])->name('locksmith.payout.request');
    Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    // Route for updating profile (pass the profile ID)
    Route::put('/locksmith/profile/{id}', [LocksmithController::class, 'updateProfile'])->name('locksmith.profile.update');
  });
});
