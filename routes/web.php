<?php

use App\Http\Controllers\Admin\AIChatLogController as AdminAIChatLogController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProviderController as AdminProviderController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\AIChatController as CustomerAIChatController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Provider\BookingController as ProviderBookingController;
use App\Http\Controllers\Provider\DashboardController as ProviderDashboardController;
use App\Http\Controllers\Provider\ProfileController as ProviderProfileController;
use App\Http\Controllers\Provider\ReviewController as ProviderReviewController;
use App\Http\Controllers\Provider\ServiceController as ProviderServiceController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\DiagnosisController;
use App\Http\Controllers\Public\ProviderController as PublicProviderController;
use App\Http\Controllers\Public\ServiceController as PublicServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/diagnosis', DiagnosisController::class)->name('diagnosis.index');
Route::get('/services', [PublicServiceController::class, 'index'])->name('services.index');
Route::get('/services/suggest', [PublicServiceController::class, 'suggest'])->name('services.suggest');
Route::get('/services/{categorySlug}/{citySlug}', [PublicServiceController::class, 'seo'])->name('services.seo');
Route::get('/services/{service}', [PublicServiceController::class, 'show'])->name('services.show');
Route::get('/providers/{providerProfile}', [PublicProviderController::class, 'show'])->name('providers.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/dashboard', DashboardRedirectController::class)->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function (): void {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

Route::middleware(['auth', 'role:customer'])->group(function (): void {
    Route::post('/services/{service}/bookings', [CustomerBookingController::class, 'store'])
        ->middleware('throttle:booking-write')
        ->name('customer.bookings.store');

    Route::prefix('customer')->name('customer.')->group(function (): void {
        Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
        Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->middleware('throttle:booking-write')->name('bookings.cancel');
        Route::patch('/bookings/{booking}/reschedule', [CustomerBookingController::class, 'requestReschedule'])->middleware('throttle:booking-write')->name('bookings.reschedule');
        Route::post('/bookings/{booking}/messages', [CustomerBookingController::class, 'storeMessage'])->middleware('throttle:booking-message')->name('bookings.messages.store');
        Route::post('/bookings/{booking}/complaints', [CustomerBookingController::class, 'storeComplaint'])->middleware('throttle:booking-write')->name('bookings.complaints.store');
        Route::get('/bookings/{booking}/reviews/create', [CustomerReviewController::class, 'create'])->name('reviews.create');
        Route::post('/bookings/{booking}/reviews', [CustomerReviewController::class, 'store'])->middleware('throttle:booking-write')->name('reviews.store');
        Route::get('/ai-chat', [CustomerAIChatController::class, 'index'])->name('ai-chat.index');
        Route::post('/ai-chat', [CustomerAIChatController::class, 'store'])->middleware('throttle:ai-chat')->name('ai-chat.store');
        Route::post('/ai-chat/recommend', [CustomerAIChatController::class, 'recommend'])->middleware('throttle:ai-chat')->name('ai-chat.recommend');
        Route::delete('/ai-chat/history', [CustomerAIChatController::class, 'destroyAll'])->middleware('throttle:ai-chat')->name('ai-chat.destroy-all');
        Route::delete('/ai-chat/{session}', [CustomerAIChatController::class, 'destroy'])->middleware('throttle:ai-chat')->name('ai-chat.destroy');
    });
});

Route::middleware(['auth', 'role:provider'])->prefix('provider')->name('provider.')->group(function (): void {
    Route::get('/dashboard', ProviderDashboardController::class)->name('dashboard');
    Route::get('/profile', [ProviderProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProviderProfileController::class, 'update'])->name('profile.update');

    Route::resource('services', ProviderServiceController::class)->except(['show']);

    Route::get('/bookings', [ProviderBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [ProviderBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/accept', [ProviderBookingController::class, 'accept'])->middleware('throttle:booking-write')->name('bookings.accept');
    Route::patch('/bookings/{booking}/reject', [ProviderBookingController::class, 'reject'])->middleware('throttle:booking-write')->name('bookings.reject');
    Route::patch('/bookings/{booking}/in-progress', [ProviderBookingController::class, 'markInProgress'])->middleware('throttle:booking-write')->name('bookings.in-progress');
    Route::patch('/bookings/{booking}/complete', [ProviderBookingController::class, 'markCompleted'])->middleware('throttle:booking-write')->name('bookings.complete');
    Route::patch('/bookings/{booking}/reschedule/approve', [ProviderBookingController::class, 'approveReschedule'])->middleware('throttle:booking-write')->name('bookings.reschedule.approve');
    Route::patch('/bookings/{booking}/reschedule/reject', [ProviderBookingController::class, 'rejectReschedule'])->middleware('throttle:booking-write')->name('bookings.reschedule.reject');
    Route::post('/bookings/{booking}/messages', [ProviderBookingController::class, 'storeMessage'])->middleware('throttle:booking-message')->name('bookings.messages.store');

    Route::get('/reviews', [ProviderReviewController::class, 'index'])->name('reviews.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/providers', [AdminProviderController::class, 'index'])->name('providers.index');
    Route::patch('/providers/{provider}/verify', [AdminProviderController::class, 'verify'])->name('providers.verify');
    Route::patch('/providers/{provider}/block', [AdminProviderController::class, 'block'])->name('providers.block');
    Route::patch('/providers/{provider}/unblock', [AdminProviderController::class, 'unblock'])->name('providers.unblock');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::patch('/complaints/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('/ai-chats', [AdminAIChatLogController::class, 'index'])->name('ai-chats.index');
});
