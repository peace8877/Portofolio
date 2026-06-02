<?php

use Illuminate\Support\Facades\Route;
use App\Models\Home;
use App\Models\aboutMe;
use App\Livewire\Pages\Login;

Route::get('/', function () {
    //mengambil data dari database
    $home = Home::find(1);
    $about = aboutMe::find(1);
    
    return view('welcome', [
        'title'       => $home ? $home->title : 'Damai Dian Saputra',
        'description' => $home ? $home->description : 'Fullstack Developer',
        'oldImage'    => $home ? $home->image : null,

        'aboutTitle'       => $about ? $about->title : 'About Me',
        'aboutDescription' => $about ? $about->description : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
        'aboutOldImage'    => $about ? $about->image : null,

        'skills' => \App\Models\skill::all(),
    ]);


    
});


Route::middleware('auth')->group(function () {
    
    // Tambahkan baris route untuk admin page ini di sini:
    Route::livewire('/admin', 'pages::admin-page')->name('admin.dashboard');
    
    Route::livewire('/home', 'pages::home-crud')->name('homes.crud');
    
    Route::livewire('/about', 'pages::about-me-crud')->name('abouts.crud');
    
    Route::livewire('/skill', 'pages::skill-crud')->name('skills.crud');
   
    Route::livewire('/porto', 'pages::porto-crud')->name('portos.crud');
});

Route::livewire('/login', 'pages::login')->name('login');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');