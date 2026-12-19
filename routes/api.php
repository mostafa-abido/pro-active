<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\PagesController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\TeamMemberController;
use App\Http\Controllers\Api\TestimonialController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Pro-Activ
|--------------------------------------------------------------------------
| Base URL: /api/v1/
| All responses are JSON.
| No authentication required for GET endpoints.
| CORS must be configured for the React frontend domain.
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ── Services ─────────────────────────────────────────────────────────
    // GET /api/v1/services         → all active services (ordered)
    // GET /api/v1/services/{id}    → single service
    Route::get('services',      [ServiceController::class, 'index']);
    Route::get('services/{id}', [ServiceController::class, 'show']);

    // ── Testimonials ──────────────────────────────────────────────────────
    // GET /api/v1/testimonials     → all active testimonials (ordered)
    Route::get('testimonials', [TestimonialController::class, 'index']);

    // ── Gallery ───────────────────────────────────────────────────────────
    // GET /api/v1/gallery          → all active gallery images (ordered)
    Route::get('gallery', [GalleryController::class, 'index']);

    // ── Contact Info ──────────────────────────────────────────────────────
    // GET  /api/v1/contact         → address, phone, whatsapp, email, opening hours, social links
    // POST /api/v1/contact/submit  → contact form submission from website
    Route::get('contact',        [ContactController::class, 'show']);
    Route::post('contact/submit', [ContactController::class, 'submit']);

    // ── Settings ──────────────────────────────────────────────────────────
    // GET /api/v1/settings         → hero section + home-visit section data
    Route::get('settings', [SettingsController::class, 'index']);

    // ── Health ────────────────────────────────────────────────────────────
    Route::get('ping', fn (): JsonResponse => response()->json(['status' => 'ok']));

    // ── Team Members ──────────────────────────────────────────────────────
    // GET /api/v1/team             → all active team members (ordered)
    Route::get('team', [TeamMemberController::class, 'index']);

    // ── FAQ ───────────────────────────────────────────────────────────────
    // GET /api/v1/faq              → all active FAQ items (ordered)
    Route::get('faq', [FaqController::class, 'index']);

    // ── Static Pages ──────────────────────────────────────────────────────
    // GET /api/v1/pages/karriere   → career page requirements + benefits
    // GET /api/v1/pages/datenschutz→ privacy policy HTML content
    // GET /api/v1/pages/impressum  → legal notice HTML content
    Route::prefix('pages')->group(function () {
        Route::get('karriere',    [PagesController::class, 'karriere']);
        Route::get('datenschutz', [PagesController::class, 'datenschutz']);
        Route::get('impressum',   [PagesController::class, 'impressum']);
    });
});
