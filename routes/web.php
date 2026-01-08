<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AboutSectionController; 
// use App\Http\Controllers\Admin\FeaturedSectionController;
// use App\Http\Controllers\Admin\SidebarLinkController;
// use App\Http\Controllers\Admin\BannerController;
// use App\Http\Controllers\Admin\SettingsController;


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/monuments', [PageController::class, 'monuments'])->name('monuments');
Route::get('/offices', [PageController::class, 'offices'])->name('offices');
Route::get('/alerts', [AlertController::class, 'index'])->name('alerts');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');



// Admin Routes (Protected by auth middleware)
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // News Management
    Route::resource('news', NewsController::class);
    
    //Featured Sections Management (only if controller exists)
    if (class_exists(\App\Http\Controllers\Admin\FeaturedSectionController::class)) {
        Route::resource('featured', \App\Http\Controllers\Admin\FeaturedSectionController::class);
    }

    //Sidebar Links Management (only if controller exists)
    if (class_exists(\App\Http\Controllers\Admin\SidebarLinkController::class)) {
        Route::resource('sidebar', \App\Http\Controllers\Admin\SidebarLinkController::class);
    }

    // Banner Settings (only if controller exists)
    if (class_exists(\App\Http\Controllers\Admin\BannerController::class)) {
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
    }

    // Site Settings (register only if controller exists)
    if (class_exists(\App\Http\Controllers\Admin\SettingsController::class)) {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    }

    // About section
    Route::resource('about', AboutSectionController::class);

    // Offices CRUD
    Route::resource('offices', \App\Http\Controllers\Admin\OfficeController::class);

    // Alerts management (admin)
    if (class_exists(\App\Http\Controllers\Admin\AlertController::class)) {
        // Use a resource route under /admin/alerts for conventional URLs and route names
        Route::resource('alerts', \App\Http\Controllers\Admin\AlertController::class)->except(['show']);
        // Toggle route for active/inactive
        Route::post('alerts/{alert}/toggle', [\App\Http\Controllers\Admin\AlertController::class, 'toggle'])->name('alerts.toggle');
    }

}); // end admin group

// Auth Routes (Laravel Breeze or Jetstream)
require __DIR__.'/auth.php';