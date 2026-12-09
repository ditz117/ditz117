<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/cv', [CvController::class, 'index'])->name('cv');
Route::get('/resume', function () {
    return redirect()->route('cv');
})->name('resume');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/download-cv', function () {
    $cvPath = public_path('assets/cv-aditya-pratama.pdf');
    if (file_exists($cvPath)) {
        return response()->download($cvPath, 'CV_Aditya_Pratama.pdf');
    }
    
    // Fallback if PDF isn't present yet: redirect to contact or show info
    return redirect()->route('cv')->with('success', 'CV PDF Aditya Pratama sedang diproses. Anda juga dapat menghubungi via kontak.');
})->name('cv.download');
