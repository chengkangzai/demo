<?php

use App\Livewire\Form;

\Illuminate\Support\Facades\Route::get('form', Form::class);

// Referral registration route
\Illuminate\Support\Facades\Route::get('/register/referral/{code}', function (string $code) {
    return redirect('/register?code=' . $code);
})->name('register.with-referral');
