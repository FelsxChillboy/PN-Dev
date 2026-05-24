<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MemberImportController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ManagementController as AdminManagementController;
use App\Http\Controllers\Admin\AdminManageController as AdminManageController;
use App\Http\Controllers\Admin\VisualController as AdminVisualController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\ReImportController as AdminReImportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MemberProfileController;
use App\Http\Controllers\SertifikatController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Public Front-End Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->name('contact.send');

// Sertifikat
Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
Route::post('/sertifikat/verify', [SertifikatController::class, 'verify'])->name('sertifikat.verify');

// Offline page for PWA
Route::get('/offline', function () {
    return view('offline');
})->name('offline');

// Exam Routes (authenticated users)
Route::middleware('auth')->prefix('exam')->name('exams.')->group(function (): void {
    Route::get('/', [ExamController::class, 'index'])->name('index');
    Route::get('/start/{exam}', [ExamController::class, 'start'])->name('start');
    Route::get('/take/{examAttempt}', [ExamController::class, 'take'])->name('take');
    Route::post('/submit/{examAttempt}', [ExamController::class, 'submit'])->name('submit');
    Route::get('/result/{examAttempt}', [ExamController::class, 'result'])->name('result');
});

// Member Profile
Route::middleware('auth')->group(function (): void {
    Route::get('/profil-saya', [MemberProfileController::class, 'index'])->name('member.profile');
    Route::get('/profil-saya/edit', [MemberProfileController::class, 'edit'])->name('member.profile.edit');
    Route::put('/profil-saya', [MemberProfileController::class, 'update'])->name('member.profile.update');
    Route::get('/profil-saya/sertifikat', [MemberProfileController::class, 'downloadCertificate'])->name('member.certificate');
});

// Admin CMS Routes (admin only)
Route::middleware(['auth:admin,web', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::resource('posts', AdminPostController::class)->except(['show']);
    Route::resource('members', AdminMemberController::class);
    Route::get('members/export', [AdminMemberController::class, 'export'])->name('members.export');
    Route::post('members/import', [MemberImportController::class, 'store'])->name('members.import');
    Route::get('members/import', [MemberImportController::class, 'create'])->name('members.import.form');
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('galleries', AdminGalleryController::class);

    // Management / Pengurus
    Route::resource('management', AdminManagementController::class);

    // Manage Admins
    Route::resource('admins', AdminManageController::class);

    // Evaluations
    Route::resource('evaluations', AdminEvaluationController::class)->only(['index', 'show', 'destroy']);

    // Visuals / Slider
    Route::get('visuals', [AdminVisualController::class, 'index'])->name('visuals.index');
    Route::post('visuals', [AdminVisualController::class, 'update'])->name('visuals.update');

    // Exams (admin & penguji)
    Route::get('exams/{exam}/results', [AdminExamController::class, 'results'])->name('exams.results');
    Route::get('exams/{exam}/results/export', [AdminExamController::class, 'exportResults'])->name('exams.results.export');
    Route::get('exams/{exam}/questions', [AdminExamController::class, 'questions'])->name('exams.questions');
    Route::post('exams/{exam}/questions', [AdminExamController::class, 'addQuestion'])->name('exams.addQuestion');
    Route::delete('exams/{exam}/questions/{question}', [AdminExamController::class, 'removeQuestion'])->name('exams.removeQuestion');
    Route::resource('exams', AdminExamController::class)->except(['show']);

    // Questions (admin & penguji)
    Route::resource('questions', AdminQuestionController::class);

    // User management
    Route::resource('users', AdminUserController::class)->except(['show']);

    // Re-Import Excel
    Route::get('reimport', [AdminReImportController::class, 'index'])->name('reimport.index');
    Route::post('reimport', [AdminReImportController::class, 'import'])->name('reimport.import');
});
