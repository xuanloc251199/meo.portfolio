<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Trang chủ dùng giao diện "Glow"; đường dẫn xem thử cũ chuyển về đây.
Route::get('/', [HomeController::class, 'glow'])->name('home');
Route::redirect('/glow', '/', 301);

// Trang chủ cũ (song ngữ, có biểu mẫu liên hệ) — giữ lại, không cho tìm kiếm.
Route::get('/classic', [HomeController::class, 'index'])->name('classic');

Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, \App\Http\Middleware\SetLocale::LOCALES, true), 404);
    session(['locale' => $locale]);

    return redirect(url()->previous() ?: route('home'));
})->name('lang.switch');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Standalone QR code generator — intentionally NOT linked from the portfolio nav.
// Reachable only via its direct URL.
Route::get('/qr', [QrController::class, 'index'])->name('qr');

// Standalone SEO article formatter — also unlisted, reachable only via its URL.
Route::get('/seo', [SeoController::class, 'index'])->name('seo');

// Giao diện portfolio mới "Sân khấu" — bản xem thử, chưa thay trang chủ.
Route::get('/stage', [HomeController::class, 'stage'])->name('stage');
