<?php

use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CabBookingController as AdminCabBookingController;
use App\Http\Controllers\Admin\CabController as AdminCabController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\GalleryItemController as AdminGalleryItemController;
use App\Http\Controllers\Admin\HotelBookingController as AdminHotelBookingController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\PageSeoController as AdminPageSeoController;
use App\Http\Controllers\Admin\PlacementApplicationController as AdminPlacementApplicationController;
use App\Http\Controllers\Admin\PlacementJobController as AdminPlacementJobController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TourCategoryController as AdminTourCategoryController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\TourGuideController as AdminTourGuideController;
use App\Http\Controllers\Admin\TourTypeController as AdminTourTypeController;
use App\Http\Controllers\Admin\TrashController as AdminTrashController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CabBookingController;
use App\Http\Controllers\CabController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\CabBookingController as CustomerCabBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\HotelBookingController as CustomerHotelBookingController;
use App\Http\Controllers\Customer\InquiryController as CustomerInquiryController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelBookingController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PlacementsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
Route::post('/tours/{tour:slug}/book', [BookingController::class, 'store'])->name('tours.book');
Route::get('/cabs', [CabController::class, 'index'])->name('cabs.index');
Route::get('/cabs/{cab:slug}', [CabController::class, 'show'])->name('cabs.show');
Route::post('/cabs/{cab:slug}/book', [CabBookingController::class, 'store'])->name('cabs.book');
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel:slug}', [HotelController::class, 'show'])->name('hotels.show');
Route::post('/hotels/{hotel:slug}/book', [HotelBookingController::class, 'store'])->name('hotels.book');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blogPost:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('placements')
    ->name('placements.')
    ->group(function (): void {
        Route::get('/', [PlacementsController::class, 'index'])->name('index');
        Route::get('/apply', [PlacementsController::class, 'apply'])->name('apply');
        Route::post('/apply', [PlacementsController::class, 'store'])->name('store');
        Route::get('/track', [PlacementsController::class, 'track'])->name('track');

        Route::middleware('auth')->group(function (): void {
            Route::get('/my-account', [PlacementsController::class, 'myApplications'])->name('my-applications');
            Route::redirect('/my-applications', '/placements/my-account');
            Route::post('/applications/{application}/withdraw', [PlacementsController::class, 'withdraw'])->name('withdraw');
            Route::get('/applications/{application}/resume', [PlacementsController::class, 'downloadResume'])->name('resume');
        });

        Route::get('/{placementJob:slug}', [PlacementsController::class, 'show'])->name('show');
    });

Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', fn () => redirect()->route('terms', [], 301));
Route::get('/privacy-policy', fn () => redirect()->route('privacy', [], 301));

Route::get('/admin/login', function () {
    return redirect()->route('login');
})->name('admin.login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::redirect('/dashboard', '/my-account');

Route::prefix('my-account')
    ->name('customer.')
    ->middleware(['auth', 'customer'])
    ->group(function (): void {
        Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/cab-bookings', [CustomerCabBookingController::class, 'index'])->name('cab-bookings.index');
        Route::post('/cab-bookings/{cabBooking}/cancel', [CustomerCabBookingController::class, 'cancel'])->name('cab-bookings.cancel');
        Route::get('/hotel-bookings', [CustomerHotelBookingController::class, 'index'])->name('hotel-bookings.index');
        Route::post('/hotel-bookings/{hotelBooking}/cancel', [CustomerHotelBookingController::class, 'cancel'])->name('hotel-bookings.cancel');
        Route::get('/inquiries', [CustomerInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::get('/seo', [AdminPageSeoController::class, 'index'])->name('seo.index');
        Route::get('/seo/{pageSeo}/edit', [AdminPageSeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo/{pageSeo}', [AdminPageSeoController::class, 'update'])->name('seo.update');

        Route::match(['get', 'post'], '/bookings/bulk-action', [AdminBookingController::class, 'bulkAction'])->name('bookings.bulk');
        Route::match(['get', 'post'], '/cabs/bulk-action', [AdminCabController::class, 'bulkAction'])->name('cabs.bulk');
        Route::match(['get', 'post'], '/cab-bookings/bulk-action', [AdminCabBookingController::class, 'bulkAction'])->name('cab-bookings.bulk');
        Route::match(['get', 'post'], '/hotels/bulk-action', [AdminHotelController::class, 'bulkAction'])->name('hotels.bulk');
        Route::match(['get', 'post'], '/hotel-bookings/bulk-action', [AdminHotelBookingController::class, 'bulkAction'])->name('hotel-bookings.bulk');
        Route::match(['get', 'post'], '/inquiries/bulk-action', [AdminInquiryController::class, 'bulkAction'])->name('inquiries.bulk');
        Route::match(['get', 'post'], '/tours/bulk-action', [AdminTourController::class, 'bulkAction'])->name('tours.bulk');
        Route::match(['get', 'post'], '/categories/bulk-action', [AdminTourCategoryController::class, 'bulkAction'])->name('categories.bulk');
        Route::match(['get', 'post'], '/tour-types/bulk-action', [AdminTourTypeController::class, 'bulkAction'])->name('tour-types.bulk');
        Route::match(['get', 'post'], '/activities/bulk-action', [AdminActivityController::class, 'bulkAction'])->name('activities.bulk');
        Route::match(['get', 'post'], '/destinations/bulk-action', [AdminDestinationController::class, 'bulkAction'])->name('destinations.bulk');
        Route::match(['get', 'post'], '/gallery/bulk-action', [AdminGalleryItemController::class, 'bulkAction'])->name('gallery.bulk');
        Route::match(['get', 'post'], '/guides/bulk-action', [AdminTourGuideController::class, 'bulkAction'])->name('guides.bulk');
        Route::match(['get', 'post'], '/testimonials/bulk-action', [AdminTestimonialController::class, 'bulkAction'])->name('testimonials.bulk');
        Route::match(['get', 'post'], '/blog-posts/bulk-action', [AdminBlogPostController::class, 'bulkAction'])->name('blog-posts.bulk');
        Route::match(['get', 'post'], '/placement-jobs/bulk-action', [AdminPlacementJobController::class, 'bulkAction'])->name('placement-jobs.bulk');
        Route::match(['get', 'post'], '/placement-applications/bulk-action', [AdminPlacementApplicationController::class, 'bulkAction'])->name('placement-applications.bulk');
        Route::get('/placement-applications/export', [AdminPlacementApplicationController::class, 'export'])->name('placement-applications.export');
        Route::get('/placement-applications/{placementApplication}/resume', [AdminPlacementApplicationController::class, 'downloadResume'])->name('placement-applications.resume');

        Route::get('/trash', [AdminTrashController::class, 'index'])->name('trash.index');
        Route::post('/trash/{trashItem}/restore', [AdminTrashController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{trashItem}', [AdminTrashController::class, 'destroy'])->name('trash.destroy');
        Route::match(['get', 'post'], '/trash/bulk-action', [AdminTrashController::class, 'bulkAction'])->name('trash.bulk');
        Route::post('/trash/empty', [AdminTrashController::class, 'emptyTrash'])->name('trash.empty');

        Route::resource('categories', AdminTourCategoryController::class);
        Route::resource('tour-types', AdminTourTypeController::class);
        Route::resource('activities', AdminActivityController::class);
        Route::resource('destinations', AdminDestinationController::class);
        Route::resource('tours', AdminTourController::class);
        Route::resource('cabs', AdminCabController::class);
        Route::resource('hotels', AdminHotelController::class);
        Route::resource('gallery', AdminGalleryItemController::class);
        Route::resource('guides', AdminTourGuideController::class);
        Route::resource('testimonials', AdminTestimonialController::class);
        Route::resource('blog-posts', AdminBlogPostController::class);
        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('cab-bookings', AdminCabBookingController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('hotel-bookings', AdminHotelBookingController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('inquiries', AdminInquiryController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('placement-jobs', AdminPlacementJobController::class);
        Route::resource('placement-applications', AdminPlacementApplicationController::class)->only(['index', 'show', 'update', 'destroy']);
    });
