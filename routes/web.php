<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/portfolio', [PublicController::class, 'portfolio'])->name('portfolio');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog');
Route::get('/blog-details', [PublicController::class, 'blogDetails'])->name('blog.details');
Route::get('/blog/{slug}', [PublicController::class, 'blogDetails'])->name('blog.show');
Route::post('/blog/{blog}/comment', [PublicController::class, 'storeComment'])->name('blog.comment');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit');
Route::post('/newsletter', [PublicController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

Route::get('/book-shoot', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book-shoot', [BookingController::class, 'store'])->name('booking.store');
Route::get('/api/booked-dates', [BookingController::class, 'availability'])->name('booking.availability');

Route::get('/admin/register', [AdminController::class, 'showRegister'])->name('admin.register');

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/register', [AdminController::class, 'Register'])->name('admin.register.submit');


Route::middleware(['auth', 'admin.idle'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    Route::post('/admin/keep-alive', [AdminController::class, 'keepAlive'])
        ->name('admin.keep-alive');
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
        ->name('admin.bookings.index');
    Route::post('/admin/bookings', [BookingController::class, 'adminStore'])
        ->name('admin.bookings.store');
    Route::patch('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('admin.bookings.status');
    Route::delete('/admin/bookings/{booking}', [BookingController::class, 'destroy'])
        ->name('admin.bookings.destroy');
    Route::patch('/admin/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])
        ->name('admin.users.toggle-status');

    // Website CMS & Contact Inquiries
    Route::get('/admin/cms', [AdminContentController::class, 'index'])->name('admin.cms.index');
    Route::post('/admin/cms/portfolio', [AdminContentController::class, 'storePortfolio'])->name('admin.cms.portfolio.store');
    Route::delete('/admin/cms/portfolio/{portfolio}', [AdminContentController::class, 'destroyPortfolio'])->name('admin.cms.portfolio.destroy');
    Route::post('/admin/cms/services', [AdminContentController::class, 'storeService'])->name('admin.cms.services.store');
    Route::patch('/admin/cms/services/{service}', [AdminContentController::class, 'updateService'])->name('admin.cms.services.update');
    Route::delete('/admin/cms/services/{service}', [AdminContentController::class, 'destroyService'])->name('admin.cms.services.destroy');
    Route::post('/admin/cms/about', [AdminContentController::class, 'updateAbout'])->name('admin.cms.about.update');
    Route::post('/admin/cms/blogs', [AdminContentController::class, 'storeBlog'])->name('admin.cms.blogs.store');
    Route::delete('/admin/cms/blogs/{blog}', [AdminContentController::class, 'destroyBlog'])->name('admin.cms.blogs.destroy');
    Route::post('/admin/cms/testimonials', [AdminContentController::class, 'storeTestimonial'])->name('admin.cms.testimonials.store');
    Route::delete('/admin/cms/testimonials/{testimonial}', [AdminContentController::class, 'destroyTestimonial'])->name('admin.cms.testimonials.destroy');
    Route::post('/admin/cms/settings', [AdminContentController::class, 'updateSettings'])->name('admin.cms.settings.update');

    Route::get('/admin/inquiries', [AdminContentController::class, 'inquiries'])->name('admin.inquiries.index');
    Route::patch('/admin/inquiries/{inquiry}/toggle', [AdminContentController::class, 'toggleInquiryStatus'])->name('admin.inquiries.toggle');
    Route::delete('/admin/inquiries/{inquiry}', [AdminContentController::class, 'destroyInquiry'])->name('admin.inquiries.destroy');
});

Route::post('/admin/Logout',[AdminController::class,'Logout'])->name('admin.logout');
