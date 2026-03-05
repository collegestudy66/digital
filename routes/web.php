<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserEnquiryController;
use Illuminate\Support\Facades\Route;

//  for guest route :
Route::middleware('guest')->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home.index');
    Route::get('/admin', [AuthController::class, 'index'])->name('admin.index');
    Route::get('/service', [ServiceController::class, 'index'])->name('service.web_development');
    Route::get('/service/brand', [ServiceController::class, 'brand_managment'])->name('service.brand_managment');
    Route::get('/service/graphic', [ServiceController::class, 'graphic_design'])->name('service.graphic_design');
    Route::get('/service/seo_services', [ServiceController::class, 'seo_services'])->name('service.seo_services');
    Route::get('/service/social_services', [ServiceController::class, 'social_services'])->name('service.social_services');
    Route::get('/service/ppc_services', [ServiceController::class, 'ppc_services'])->name('service.ppc_services');
    Route::get('/service/meta_ads', [ServiceController::class, 'meta_ads'])->name('service.meta_ads');
    Route::get('/service/website_analysis', [ServiceController::class, 'website_analysis'])->name('service.website_analysis');

    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::get('/about/contact_us', [AboutController::class, 'contact_us'])->name('about.contact_us');
    Route::get('/about/blog', [AboutController::class, 'blog'])->name('about.blog');

    Route::post('/ppc_userdetails', [ServiceController::class, 'ppc_userdetails'])->name('ppc_userdetails');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    // USER ENQUIRY :
    Route::post('/enquiry-store', [UserEnquiryController::class, 'store'])->name('enquiry.store');
    Route::post('/enquiry-save', [UserEnquiryController::class, 'budge_save'])->name('enquiry.budge_save');
    Route::post('/service', [UserEnquiryController::class, 'web_enquiry'])->name('enquiry.web_enquiry');
    Route::post('/service/brand', [UserEnquiryController::class, 'brand_enquiry'])->name('enquiry.brand_enquiry');
    Route::post('/about/contact_us', [ContactController::class, 'store'])->name('about.store');
    Route::post('/service/graphic', [UserEnquiryController::class, 'graphic_enquiry'])->name('enquiry.graphic_enquiry');
    Route::post('/service/social_services', [UserEnquiryController::class, 'seo_media_services'])->name('enquiry.seo_media_services');
    Route::post('/service/meta_ads', [UserEnquiryController::class, 'meta_enquiry'])->name('enquiry.meta_enquiry');
    Route::post('/service/website_analysis', [UserEnquiryController::class, 'website_analysis'])->name('enquiry.website_analysis');

});

// for Admin panel after login :
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/blog', [BlogController::class, 'blog'])->name('admin.blog');
    Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});
