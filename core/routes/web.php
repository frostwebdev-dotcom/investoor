<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\SiteController;

// Submit user data
Route::post('/user/data-submit', [UserController::class, 'userDataSubmit'])->name('user.data.submit');

// Admin order index with required user_id
Route::get('admin/order/{user_id}', [OrderController::class, 'index'])->name('admin.order.index');

// Clear cache
Route::get('/clear', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared';
})->name('clear.cache');

// Redirect to new route permanently
Route::get('/network-marketing', fn() => redirect('/policy/partner', 301));

// YouTube ad campaign landing page
Route::get('/youtube', [SiteController::class, 'youtubeLanding'])->name('youtube.landing');

// Cron job route
Route::get('cron', [CronController::class, 'cron'])->name('cron');

// ---------------------
// User Support Ticket
// ---------------------
Route::controller(TicketController::class)
    ->prefix('ticket')
    ->name('ticket.')
    ->group(function () {
        Route::get('/', 'supportTicket')->name('index');
        Route::get('new', 'openSupportTicket')->name('open');
        Route::post('create', 'storeSupportTicket')->name('store');
        Route::get('view/{ticket}', 'viewTicket')->name('view');
        Route::post('reply/{id}', 'replyTicket')->name('reply');
        Route::post('close/{id}', 'closeTicket')->name('close');
        Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
    });

// ---------------------
// Site Pages & Content
// ---------------------
Route::controller(SiteController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');

    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('/products/{catId?}', 'products')->name('products');
    Route::get('/product/{id}/{slug}', 'productDetails')->name('product.details');

    Route::get('/academy', 'blog')->name('blog');
    Route::get('academy/{slug}', 'blogDetails')->name('blog.details');
    Route::get('faq', 'faq')->name('faq');
    Route::get('tradings', 'trading')->name('trading');

    Route::post('/check/referral', 'checkUsername')->name('check.referral');
    Route::post('/get/user/position', 'userPosition')->name('get.user.position');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')
        ->withoutMiddleware('maintenance')->name('placeholder.image');

    Route::get('maintenance-mode', 'maintenance')
        ->withoutMiddleware('maintenance')->name('maintenance');

    // Dynamic pages and homepage
    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});
