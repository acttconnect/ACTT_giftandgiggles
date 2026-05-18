<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\Frontend\UserDashboardController;
use App\Http\Controllers\{
    AdminVendorController, AdminCategoryController, AdminProductController,
    AdminUserController, UserAuthController, AdminBlogController,
    AdminOrderController, AdminPaymentController, AdminContactController,
    AdminDashboardController, AdminGlobleSearchController,
    ProfileController as AdminProfileController, 
    ContactController as FrontendContactController,ContactController,PasswordController,UserPasswordController,ReviewsController,NotificationController,
    ProductReportController,RazorpayController
};
use App\Http\Controllers\Frontend\{
    ShopController, CartController, CheckoutController, HomeController,
    OrderController as FrontendOrderController, 
    BlogController as FrontendBlogController,
    ProfileController as FrontendProfileController,
};

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('user.register');
    Route::get('/admin/login', [UserAuthController::class, 'showAdminLogin'])->name('admin.login');

    Route::post('/login-submit', [UserAuthController::class, 'login'])->name('user.login.submit');
    Route::post('/admin/login-submit', [UserAuthController::class, 'adminLogin'])->name('admin.login.submit');
    Route::post('/register-submit', [UserAuthController::class, 'register'])->name('user.register.submit');
    
// Handle vendor register submit 
Route::get('/vendor/register', [UserAuthController::class, 'showVendorRegister'])
    ->name('vendor.register');
Route::post('/vendor/register', [UserAuthController::class, 'vendorRegister'])
    ->name('vendor.register.submit');

    // Forgot password
    Route::get('/forgot-password', [PasswordController::class, 'showForgotForm'])
    ->name('password.forgot');

Route::post('/send-otp', [PasswordController::class, 'sendOtp'])
    ->name('password.sendOtp');

Route::get('/verify-otp', [PasswordController::class, 'showVerifyOtpForm'])
    ->name('password.verifyOtpForm');

Route::post('/verify-otp', [PasswordController::class, 'verifyOtp'])
    ->name('password.verifyOtp');

Route::get('/reset-password', [PasswordController::class, 'showResetPasswordForm'])
    ->name('password.resetForm');

Route::post('/reset-password', [PasswordController::class, 'resetPassword'])
    ->name('password.reset');

    ///
    // User Forgot Password
Route::get('/user/forgot-password', [UserPasswordController::class, 'showForgotForm'])
    ->name('user.password.forgot');

Route::post('/user/send-otp', [UserPasswordController::class, 'sendOtp'])
    ->name('user.password.sendOtp');

Route::get('/user/verify-otp', [UserPasswordController::class, 'showVerifyOtpForm'])
    ->name('user.password.verifyOtpForm');

Route::post('/user/verify-otp', [UserPasswordController::class, 'verifyOtp'])
    ->name('user.password.verifyOtp');

Route::get('/user/reset-password', [UserPasswordController::class, 'showResetPasswordForm'])
    ->name('user.password.resetForm');

Route::post('/user/reset-password', [UserPasswordController::class, 'resetPassword'])
    ->name('user.password.reset');
    


});
Route::post('/notification/read/{id}', [NotificationController::class, 'markAsRead']);
Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');
Route::get('/become-vendor', function () {
    if (auth()->check()) {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return redirect()->route('admin.login');
})->name('become.vendor');

/* ======================
   FRONTEND PUBLIC
====================== */
Route::get('/', [HomeController::class, 'index'])->name('home'); 
Route::get('/deals/{type}', [HomeController::class, 'dealProducts'])->name('deals');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{product}', [ShopController::class, 'show'])->name('product.show');
Route::post('/product/{product}/review', [ShopController::class, 'storeReview'])->name('product.review.store');
Route::get('/category/{id}', [ShopController::class, 'categoryShow'])->name('category.show');
Route::get('/subcategory/{id}', [ShopController::class, 'subCategoryShow'])->name('subcategory.show');
Route::get('/search', [ShopController::class, 'search'])->name('product.search');
Route::get('/category/{category}', [ShopController::class, 'categoryShow'])->name('category.show');

Route::get('/blogs', [FrontendBlogController::class, 'index'])->name('frontend.blogs');
Route::get('/blogs/{blog}', [FrontendBlogController::class, 'show'])->name('frontend.blogs.show');
Route::get('/contact-us', [FrontendContactController::class, 'index'])->name('frontend.contact');
Route::post('/contact-us', [FrontendContactController::class, 'store'])->name('contact.store'); 
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});
Route::get('/view-shop', function () {
    return view('frontend.view-shop');
})->name('view.shop');

Route::get('/auth/google/callback', [UserAuthController::class,'googleLogin']);

Route::get('login/facebook', [UserAuthController::class, 'facebookRedirect']);
Route::get('login/facebook/callback', [UserAuthController::class, 'facebookCallback']);

Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.index');
    Route::post('/cart/add/{product}', 'add')->name('cart.add');
    Route::post('/cart/update', 'update')->name('cart.update');
    Route::delete('/cart/{id}', 'remove')->name('cart.remove');
});

Route::post('/razorpay/create-order', [RazorpayController::class, 'createOrder'])->name('razorpay.create');
Route::post('/razorpay/success', [RazorpayController::class, 'success'])->name('razorpay.success');




/* ======================
   AUTH USER ROUTES
====================== */
Route::middleware('auth:web')->group(function () {

// web.php

Route::post('/dashboard/store-address', [UserDashboardController::class, 'storeAddress'])
    ->name('user.address.store');

    
        ////////user dashboard/////////////////////
 Route::get('/user-dashboard', [UserDashboardController::class, 'dashboard'])
        ->name('user.dashboard');
Route::post('/dashboard/profile',[UserDashboardController::class,'updateProfile'])->name('user.profile.update');
Route::post('/dashboard/password',[UserDashboardController::class,'changePassword'])->name('user.password.update');

// web.php

////////user dashboard end/////////////////////

    Route::post('/buy-now/{product}', [CheckoutController::class, 'buyNow'])->name('buy.now');


  Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/place', [CheckoutController::class, 'place'])->name('checkout.place');

    Route::get('/my-profile', [FrontendProfileController::class, 'profile'])->name('frontend.profile');
    Route::get('/my-orders', [FrontendOrderController::class, 'index'])->name('frontend.orders');
    Route::get('/my-orders/{order}', [FrontendOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/tracking', [FrontendOrderController::class, 'tracking'])
    ->name('orders.tracking');

        Route::get('/orders/{order}/invoice', [FrontendOrderController::class, 'downloadInvoice'])
            ->name('orders.invoice');


});

/* ======================
   DASHBOARD (ADMIN + VENDOR)
====================== */
Route::middleware(['auth:admin,vendor'])
    ->prefix('dashboard')
    ->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

 Route::get('/dashboard/search', [AdminGlobleSearchController::class, 'globalSearch'])->name('global.search');

    Route::resource('products', AdminProductController::class);
    Route::put('/products/{id}/toggle-status',
    [AdminProductController::class,'toggleStatus']
)->name('products.toggleStatus');
    Route::resource('categories', AdminCategoryController::class)->names(['index' => 'categories']);
    Route::resource('blogs', AdminBlogController::class)->names(['index' => 'blogs']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    Route::get('reviews', [ReviewsController::class, 'index'])->name('reviews.index');
    Route::delete('reviews/{id}', [ReviewsController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/admin/notifications/create', [NotificationController::class, 'create'])->name('admin.notifications.create');
    Route::post('/admin/notifications/send', [NotificationController::class, 'sendNotification'])->name('admin.notifications.send');
    Route::post('/mark-notification-read/{id}', [NotificationController::class, 'markAsRead'])
    ->name('notification.read');

    Route::get('/reports/product-sales', [ProductReportController::class, 'index'])
    ->name('reports.product.sales');

    /* ======================
       ADMIN ONLY
    ====================== */
    Route::middleware('can:admin-only')->group(function () {
        Route::resource('vendors', AdminVendorController::class)->names(['index' => 'vendors']);
        Route::patch('/vendors/{vendor}/approve', [AdminVendorController::class, 'approve'])->name('vendors.approve');
        Route::patch('/vendors/{vendor}/reject', [AdminVendorController::class, 'reject'])->name('vendors.reject');
        Route::get('/vendor-details/{id}', [AdminVendorController::class, 'getVendorDetails']);

        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::get('/users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::get('/users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments');
        Route::get('/contact', [AdminContactController::class, 'index'])->name('contact');
        Route::get('/dashboard/contact/{id}/read', [ContactController::class, 'markRead'])->name('contact.read');

    });
});
