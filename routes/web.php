<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ChatbotController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminConsultationController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminChatbotKnowledgeController;
use App\Http\Controllers\Admin\AdminTransformationController;
use App\Http\Controllers\Admin\AdminTestimonialController;

// Language Switcher Route
Route::get('/locale/{lang}', function ($lang) {
    if (in_array($lang, ['id', 'en'])) {
        session(['locale' => $lang]);
        app()->setLocale($lang);
    }
    return redirect()->back(fallback: route('home'));
})->name('locale.switch');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::post('/ulasan', [ServiceController::class, 'storeReview'])->name('reviews.store');
Route::get('/konsultasi', [ConsultationController::class, 'index'])->name('consultation.index');
Route::post('/konsultasi', [ConsultationController::class, 'store'])->name('consultation.store');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/portofolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portofolio/{project}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');
Route::post('/chatbot/message', [ChatbotController::class, 'ask'])
    ->middleware('throttle:20,1')
    ->name('chatbot.ask');

// Admin Auth Routes
Route::redirect('/admin', '/admin/login');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/maintenance/toggle', [AdminDashboardController::class, 'toggleMaintenance'])->name('maintenance.toggle');

    Route::resource('services', AdminServiceController::class);
    Route::resource('projects', AdminProjectController::class);
    Route::patch('transformations/{transformation}/toggle-featured', [AdminTransformationController::class, 'toggleFeatured'])->name('transformations.toggleFeatured');
    Route::resource('transformations', AdminTransformationController::class);
    Route::patch('testimonials/{testimonial}/toggle-published', [AdminTestimonialController::class, 'togglePublished'])->name('testimonials.togglePublished');
    Route::resource('testimonials', AdminTestimonialController::class);
    Route::resource('posts', AdminPostController::class);
    Route::resource('faqs', AdminFaqController::class);

    // Chatbot Knowledge Base & User Logs
    Route::get('bot-knowledges/logs', [AdminChatbotKnowledgeController::class, 'logs'])->name('bot-knowledges.logs');
    Route::patch('bot-knowledges/logs/{log}/resolve', [AdminChatbotKnowledgeController::class, 'resolveLog'])->name('bot-knowledges.logs.resolve');
    Route::delete('bot-knowledges/logs/{log}', [AdminChatbotKnowledgeController::class, 'destroyLog'])->name('bot-knowledges.logs.destroy');
    Route::patch('bot-knowledges/{bot_knowledge}/toggle', [AdminChatbotKnowledgeController::class, 'toggleActive'])->name('bot-knowledges.toggle');
    Route::resource('bot-knowledges', AdminChatbotKnowledgeController::class);

    Route::get('consultations', [AdminConsultationController::class, 'index'])->name('consultations.index');
    Route::get('consultations/{consultation}', [AdminConsultationController::class, 'show'])->name('consultations.show');
    Route::patch('consultations/{consultation}/status', [AdminConsultationController::class, 'updateStatus'])->name('consultations.updateStatus');
    Route::delete('consultations/{consultation}', [AdminConsultationController::class, 'destroy'])->name('consultations.destroy');
});
