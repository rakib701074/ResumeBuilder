<?php

use App\Http\Controllers\ProfileController;
use App\Models\Resume;
use App\Models\ResumeTemplate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\ResumeController;

Route::get('/', function () {
    $templates = Schema::hasTable('resume_templates')
        ? ResumeTemplate::where('status', true)->get()
        : collect();

    $resume = Auth::check() && Schema::hasTable('resumes')
        ? Resume::firstOrCreate(['user_id' => Auth::id()])
        : null;

    return view('home', compact('templates', 'resume'));
});

Route::post('/stripe/webhook', [ResumeController::class, 'stripeWebhook'])->name('stripe.webhook');

Route::get('/dashboard', function () {
    return redirect()->route('templates');
})->middleware(['auth', 'verified'])->name('dashboard');


// start
Route::middleware(['auth'])->group(function () {
    Route::get('/templates', [ResumeController::class, 'templates'])->name('templates');
    Route::get('/admin/templates', [ResumeController::class, 'adminTemplates'])->name('admin.templates.index');
    Route::post('/admin/templates', [ResumeController::class, 'storeTemplate'])->name('admin.templates.store');
    Route::put('/admin/templates/{template}', [ResumeController::class, 'updateTemplate'])->name('admin.templates.update');
    Route::delete('/admin/templates/{template}', [ResumeController::class, 'destroyTemplate'])->name('admin.templates.destroy');
    Route::get('/payments', [ResumeController::class, 'payments'])->name('payments.index');
    Route::get('/admin/payments', [ResumeController::class, 'adminPayments'])->name('admin.payments.index');
    Route::get('/admin/payments/export', [ResumeController::class, 'adminPaymentsExport'])->name('admin.payments.export');
    Route::post('/template/select/{id}', [ResumeController::class, 'selectTemplate'])->name('template.select');
    Route::get('/upgrade', [ResumeController::class, 'upgrade'])->name('upgrade');
    Route::post('/upgrade', [ResumeController::class, 'processUpgrade'])->name('upgrade.process');
    Route::post('/upgrade/stripe-checkout', [ResumeController::class, 'stripeCheckout'])->name('upgrade.stripe.checkout');
    Route::get('/upgrade/success', [ResumeController::class, 'upgradeSuccess'])->name('upgrade.success');

    Route::get('/resume/edit', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::post('/resume/update', [ResumeController::class, 'update'])->name('resume.update');
    Route::post('/resume/section-order', [ResumeController::class, 'updateSectionOrder'])->name('resume.section-order.update');

    Route::get('/resume/preview', [ResumeController::class, 'preview'])->name('resume.preview');
    Route::get('/resume/download', [ResumeController::class, 'download'])->name('resume.download');
});
// end  


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
