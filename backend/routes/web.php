<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\TemplateCategoryController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\InvitationController;
use App\Http\Controllers\Customer\InvitationCoupleController;
use App\Http\Controllers\Customer\InvitationEventController;
use App\Http\Controllers\Customer\InvitationStoryController;
use App\Http\Controllers\Customer\InvitationGalleryController;
use App\Http\Controllers\Customer\InvitationMusicController;
use App\Http\Controllers\Customer\SubscriptionController;
use App\Http\Controllers\Customer\GiftAccountController;
use App\Http\Controllers\Customer\InvitationSettingController;
use App\Http\Controllers\Customer\GuestController;
use App\Http\Controllers\Customer\InvitationInteractionController;
use App\Http\Controllers\Customer\InvitationDomainController;
use App\Http\Controllers\PublicInvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');

// Redirect dashboard by role
Route::get('/dashboard', function () {
    $user = auth()->user();
    return $user->isSuperAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('customer.dashboard');
})->middleware('auth')->name('dashboard');

// Admin
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Customers
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::patch('/customers/{customer}/toggle', [CustomerController::class, 'toggleActive'])->name('customers.toggle');

        // Packages
        Route::resource('packages', PackageController::class)->except(['show']);

        // Template Categories
        Route::resource('template-categories', TemplateCategoryController::class)->except(['show', 'create', 'edit']);

        // Templates
        Route::resource('templates', TemplateController::class)->except(['show']);

        // Payments
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
        Route::patch('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

        // Payment Methods
        Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);

        // Site Settings
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

        // Laporan Transaksi
        Route::get('/reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
        Route::get('/reports/transactions/export', [ReportController::class, 'exportTransactions'])->name('reports.transactions.export');
    });

// Customer
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');

        // Invitations
        Route::resource('invitations', InvitationController::class)->except(['show']);
        Route::post('invitations/{invitation}/publish', [InvitationController::class, 'publish'])->name('invitations.publish');

        // Invitation Couple (4A)
        Route::get('invitations/{invitation}/couple', [InvitationCoupleController::class, 'edit'])->name('invitations.couple.edit');
        Route::put('invitations/{invitation}/couple', [InvitationCoupleController::class, 'update'])->name('invitations.couple.update');

        // Invitation Events (4B)
        Route::get('invitations/{invitation}/events', [InvitationEventController::class, 'index'])->name('invitations.events.index');
        Route::post('invitations/{invitation}/events', [InvitationEventController::class, 'store'])->name('invitations.events.store');
        Route::put('invitations/{invitation}/events/{event}', [InvitationEventController::class, 'update'])->name('invitations.events.update');
        Route::delete('invitations/{invitation}/events/{event}', [InvitationEventController::class, 'destroy'])->name('invitations.events.destroy');

        // Invitation Stories (4C)
        Route::get('invitations/{invitation}/stories', [InvitationStoryController::class, 'index'])->name('invitations.stories.index');
        Route::post('invitations/{invitation}/stories', [InvitationStoryController::class, 'store'])->name('invitations.stories.store');
        Route::put('invitations/{invitation}/stories/{story}', [InvitationStoryController::class, 'update'])->name('invitations.stories.update');
        Route::delete('invitations/{invitation}/stories/{story}', [InvitationStoryController::class, 'destroy'])->name('invitations.stories.destroy');

        // Invitation Galleries (4D)
        Route::get('invitations/{invitation}/galleries', [InvitationGalleryController::class, 'index'])->name('invitations.galleries.index');
        Route::post('invitations/{invitation}/galleries', [InvitationGalleryController::class, 'store'])->name('invitations.galleries.store');
        Route::delete('invitations/{invitation}/galleries/{gallery}', [InvitationGalleryController::class, 'destroy'])->name('invitations.galleries.destroy');

        // Subscriptions & Payments
        Route::get('subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('subscriptions/checkout/{package}', [SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
        Route::post('subscriptions/checkout/{package}', [SubscriptionController::class, 'storeCheckout'])->name('subscriptions.store-checkout');
        Route::get('payments/{payment}', [SubscriptionController::class, 'showPayment'])->name('subscriptions.show-payment');
        Route::post('payments/{payment}/proof', [SubscriptionController::class, 'uploadProof'])->name('subscriptions.upload-proof');

        // Invitation Music (4E)
        Route::get('invitations/{invitation}/music', [InvitationMusicController::class, 'edit'])->name('invitations.music.edit');
        Route::put('invitations/{invitation}/music', [InvitationMusicController::class, 'update'])->name('invitations.music.update');
        Route::delete('invitations/{invitation}/music/audio', [InvitationMusicController::class, 'destroyAudio'])->name('invitations.music.destroy-audio');

        // Gift Accounts (4F)
        Route::get('invitations/{invitation}/gifts', [GiftAccountController::class, 'index'])->name('invitations.gifts.index');
        Route::post('invitations/{invitation}/gifts', [GiftAccountController::class, 'store'])->name('invitations.gifts.store');
        Route::put('invitations/{invitation}/gifts/{account}', [GiftAccountController::class, 'update'])->name('invitations.gifts.update');
        Route::delete('invitations/{invitation}/gifts/{account}', [GiftAccountController::class, 'destroy'])->name('invitations.gifts.destroy');

        // Invitation Settings (4G)
        Route::get('invitations/{invitation}/settings', [InvitationSettingController::class, 'edit'])->name('invitations.settings.edit');
        Route::put('invitations/{invitation}/settings', [InvitationSettingController::class, 'update'])->name('invitations.settings.update');

        // Guests (4H)
        Route::get('invitations/{invitation}/guests', [GuestController::class, 'index'])->name('invitations.guests.index');
        Route::post('invitations/{invitation}/guests', [GuestController::class, 'store'])->name('invitations.guests.store');
        Route::put('invitations/{invitation}/guests/{guest}', [GuestController::class, 'update'])->name('invitations.guests.update');
        Route::delete('invitations/{invitation}/guests/{guest}', [GuestController::class, 'destroy'])->name('invitations.guests.destroy');

        // Preview (4I)
        Route::get('invitations/{invitation}/preview', [InvitationController::class, 'preview'])->name('invitations.preview');

        // RSVP, Wishes, Statistik (4J/5C)
        Route::get('invitations/{invitation}/rsvps', [InvitationInteractionController::class, 'rsvps'])->name('invitations.rsvps.index');
        Route::delete('invitations/{invitation}/rsvps/{rsvp}', [InvitationInteractionController::class, 'destroyRsvp'])->name('invitations.rsvps.destroy');
        Route::get('invitations/{invitation}/wishes', [InvitationInteractionController::class, 'wishes'])->name('invitations.wishes.index');
        Route::patch('invitations/{invitation}/wishes/{wish}/toggle', [InvitationInteractionController::class, 'toggleWish'])->name('invitations.wishes.toggle');
        Route::delete('invitations/{invitation}/wishes/{wish}', [InvitationInteractionController::class, 'destroyWish'])->name('invitations.wishes.destroy');
        Route::get('invitations/{invitation}/statistics', [InvitationInteractionController::class, 'statistics'])->name('invitations.statistics.index');
        
        // Domains (URL & subdomain)
        Route::get('invitations/{invitation}/domains', [InvitationDomainController::class, 'index'])->name('invitations.domains.index');
        Route::post('invitations/{invitation}/domains', [InvitationDomainController::class, 'store'])->name('invitations.domains.store');
        Route::delete('invitations/{invitation}/domains/{domain}', [InvitationDomainController::class, 'destroy'])->name('invitations.domains.destroy');
    });

// Public Invitation (5A)
Route::get('/i/{slug}', [PublicInvitationController::class, 'show'])->name('public.invitation');

Route::post('/i/{slug}/rsvp', [PublicInvitationController::class, 'storeRsvp'])->name('public.rsvp');
Route::post('/i/{slug}/wishes', [PublicInvitationController::class, 'storeWish'])->name('public.wishes');