<?php

use App\Http\Controllers\AbstractSubmissionController;
use App\Http\Controllers\ContactLeadController;
use App\Http\Controllers\MailPreviewController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RegistrationFileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home.index')->name('home');

Route::view('/abstracts-submit', 'pages.registration.abstract-info')->name('abstract');
Route::view('/about/quy-nhon', 'pages.about.quy-nhon')->name('about.quy-nhon');
Route::view('/sponsor/invitation', 'pages.updating', ['pageTitle' => 'Thư mời tài trợ / Sponsorship Invitation'])->name('sponsor.invitation');
Route::view('/galleries', 'pages.updating', ['pageTitle' => 'Thư viện ảnh / Galleries'])->name('galleries');

Route::view('/about', 'pages.updating', ['pageTitle' => 'Hội nghị / About VSIR 2027'])->name('about');
Route::view('/about/organizing-committee', 'pages.about.vsir-committee')->name('about.organizing-committee');
Route::redirect('/about/venue', '/#venue')->name('about.venue');

Route::redirect('/speakers', '/faculty', 301);

Route::view('/schedule', 'pages.updating', ['pageTitle' => 'Chương trình / Program'])->name('schedule');

Route::view('/faculty', 'pages.updating', ['pageTitle' => 'Chủ tọa, báo cáo viên / Chairs & Speakers'])->name('faculty');

Route::get('/registration', [RegistrationController::class, 'form'])->name('registration');
Route::get('/registration/delegate-registration', [RegistrationController::class, 'form'])->name('registration.delegate-registration');
Route::get('/registration/international-registration', [RegistrationController::class, 'formInternational'])->name('registration.international-registration');
Route::post('/registration/submit', [RegistrationController::class, 'submit'])->name('registration.submit');
Route::get('/registration/payment/callback', [RegistrationController::class, 'paymentCallback'])->name('registration.payment.callback');
Route::get('/registration/dr', [RegistrationController::class, 'paymentCallback'])->name('payment.registration.dr');
Route::get('/registration/payment/success/{registration?}', [RegistrationController::class, 'paymentSuccess'])->name('registration.payment.success');
Route::get('/registration/payment/cancel/{registration?}', [RegistrationController::class, 'paymentCancel'])->name('registration.payment.cancel');
Route::get('/registration/payment/error/{registration?}', [RegistrationController::class, 'paymentError'])->name('registration.payment.error');
Route::get('/registration/closed', [RegistrationController::class, 'closed'])->name('registration.closed');
Route::middleware('auth')->group(function () {
    Route::get('/registration/files/{registration}/degree', [RegistrationFileController::class, 'degree'])
        ->name('registration.files.degree');
});
Route::get('/registration/abstract-submission', [AbstractSubmissionController::class, 'form'])->name('registration.abstract-submission');
Route::get('/registration/abstract-submission/international', [AbstractSubmissionController::class, 'formInternational'])->name('registration.abstract-submission.international');
Route::post('/registration/abstract-submission/submit', [AbstractSubmissionController::class, 'submit'])->name('registration.abstract-submission.submit');
Route::get('/registration/abstract-submission/closed', [AbstractSubmissionController::class, 'closed'])->name('registration.abstract-submission.closed');

Route::view('/travel-support', 'pages.updating', ['pageTitle' => 'Hậu cần / Travel Support'])->name('travel-support');
Route::view('/travel-support/vietnam-visa', 'pages.updating', ['pageTitle' => 'Visa / Vietnam Visa'])->name('travel-support.vietnam-visa');
Route::view('/travel-support/transportation', 'pages.updating', ['pageTitle' => 'Di chuyển / Transportation'])->name('travel-support.transportation');
Route::view('/travel-support/accommodation', 'pages.updating', ['pageTitle' => 'Lưu trú / Accommodation'])->name('travel-support.accommodation');

Route::view('/sponsor', 'pages.updating', ['pageTitle' => 'Nhà tài trợ / Sponsors'])->name('sponsor');

Route::view('/blog', 'pages.updating', ['pageTitle' => 'Tin tức & sự kiện / News & Events'])->name('blog');

Route::get('/blog/{slug}', function () {
    return view('pages.updating', ['pageTitle' => 'Tin tức & sự kiện / News & Events']);
})->name('blog.show');

Route::view('/contact', 'pages.updating', ['pageTitle' => 'Liên hệ / Contact'])->name('contact');
Route::post('/contact-lead', [ContactLeadController::class, 'store'])->name('contact-lead.store');

Route::get('/dev/mail-preview', MailPreviewController::class)->name('dev.mail-preview');
