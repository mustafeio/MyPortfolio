
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;

// Admin Controllers
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

// Models
use App\Models\Project;
use App\Models\Certificate;
use App\Models\Message;


/*
|--------------------------------------------------------------------------
| PUBLIC PORTFOLIO PAGES
|--------------------------------------------------------------------------
*/




Route::get('/', [PortfolioController::class, 'index'])
    ->name('portfolio.home');

Route::get('/about', [PortfolioController::class, 'about'])
    ->name('portfolio.about');

Route::get('/skills', [PortfolioController::class, 'skills'])
    ->name('portfolio.skills');

Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('portfolio.projects');

Route::get('/certificates', [PortfolioController::class, 'certificates'])
    ->name('portfolio.certificates');

Route::get('/education', [PortfolioController::class, 'education'])
    ->name('portfolio.education');

Route::get('/contact', [PortfolioController::class, 'contact'])
    ->name('portfolio.contact');



/*
|--------------------------------------------------------------------------
| DEFAULT AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/admin', function () {

        $projectsCount = Project::count();
        $certificatesCount = Certificate::count();
        $messagesCount = Message::count();

        return view('admin.dashboard', compact(
            'projectsCount',
            'certificatesCount',
            'messagesCount'
        ));

    })->name('admin.dashboard');


    // Projects
    Route::resource('admin/projects', ProjectController::class)
        ->names('admin.projects');


    // Certificates
    Route::resource('admin/certificates', CertificateController::class)
        ->except(['show'])
        ->names('admin.certificates');


    // Skills
    Route::resource('admin/skills', SkillController::class)
        ->except(['show'])
        ->names('admin.skills');


    // Education
    Route::resource('admin/education', EducationController::class)
        ->except(['show'])
        ->names('admin.education');


    // Messages
    Route::resource('admin/messages', MessageController::class)
        ->except(['create', 'store', 'edit'])
        ->names('admin.messages');


    // Settings
    Route::get('/admin/settings', [SettingController::class, 'index'])
        ->name('admin.settings.index');

    Route::put('/admin/settings', [SettingController::class, 'update'])
        ->name('admin.settings.update');


    // Portfolio Profile Management
    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::put('/admin/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');

});


require __DIR__.'/auth.php';
