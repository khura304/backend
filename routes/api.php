<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\CustomBookingController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/me', [AuthController::class, 'me']);
    Route::put('/update-profile', [AuthController::class, 'updateProfile'])->middleware('auth:api');
});

// Public Routes
Route::get('/destinations', [DestinationController::class, 'index']);
Route::get('/destinations/{id}', [DestinationController::class, 'show']);
Route::get('/tours', [TourController::class, 'index']);
Route::get('/tours/{id}', [TourController::class, 'show']);
Route::get('/settings', [SiteSettingController::class, 'index']);
Route::get('/pages/{slug}', [PageController::class, 'show']);
Route::get('/testimonials', [TestimonialController::class, 'index']);
Route::get('/testimonials', [TestimonialController::class, 'index']);
Route::get('/faqs', [FaqController::class, 'index']);
Route::get('/gallery', [AdminGalleryController::class, 'index']);
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blogs/{slug}', [BlogController::class, 'show']);

// Admin/Protected Routes
Route::group(['middleware' => 'auth:api'], function() {
    Route::post('/destinations', [DestinationController::class, 'store']);
    Route::put('/destinations/{id}', [DestinationController::class, 'update']);
    Route::delete('/destinations/{id}', [DestinationController::class, 'destroy']);
    
    Route::post('/tours', [TourController::class, 'store']);
    Route::put('/tours/{id}', [TourController::class, 'update']);
    Route::delete('/tours/{id}', [TourController::class, 'destroy']);

    // Booking Routes
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);

    // Payment Routes
    Route::post('/payments/create-session', [PaymentController::class, 'createSession']);
    Route::post('/payments/success', [PaymentController::class, 'handleSuccess']);

    // Review Routes
    Route::get('/reviews', [ReviewController::class, 'index'])->withoutMiddleware('auth:api');
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Admin Routes
    Route::get('/admin/stats', [AdminController::class, 'stats']);
    Route::get('/admin/bookings', [AdminController::class, 'bookings']);
    Route::delete('/admin/bookings/{id}', [AdminController::class, 'cancelBooking']);

    // Site Settings & Pages
    Route::put('/admin/settings', [SiteSettingController::class, 'update']);
    Route::get('/admin/pages', [PageController::class, 'index']);
    Route::post('/admin/pages', [PageController::class, 'store']);
    Route::put('/admin/pages/{slug}', [PageController::class, 'update']);
    
    // Admin Review Moderation Routes
    Route::get('/admin/reviews', [AdminController::class, 'reviews']);
    Route::patch('/admin/reviews/{id}/approve', [AdminController::class, 'approveReview']);
    Route::patch('/admin/reviews/{id}/reject', [AdminController::class, 'rejectReview']);
    Route::delete('/admin/reviews/{id}', [AdminController::class, 'deleteReview']);

    // Admin Testimonial Routes
    Route::apiResource('admin/testimonials', AdminTestimonialController::class);

    // Admin FAQ Routes
    Route::apiResource('admin/faqs', AdminFaqController::class);

    // Admin Gallery Routes
    Route::apiResource('admin/gallery', AdminGalleryController::class);

    // Admin Blog Routes
    Route::apiResource('admin/blogs', AdminBlogController::class);

    // Admin Custom Booking Routes
    Route::get('/admin/custom-bookings', [CustomBookingController::class, 'index']);
    Route::get('/admin/custom-bookings/{id}', [CustomBookingController::class, 'show']);
    Route::patch('/admin/custom-bookings/{id}/status', [CustomBookingController::class, 'updateStatus']);
    Route::delete('/admin/custom-bookings/{id}', [CustomBookingController::class, 'destroy']);
});
