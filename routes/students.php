<?php 

use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentDashhboard;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => 'auth',
    'as' => 'students.',
    'prefix' => 'student'
],function() {
    Route::get('/dashboard', [StudentDashhboard::class, 'index'])->name('dashboard.index'); 
    Route::get('/profile', [StudentDashhboard::class, 'profile'])->name('dashboard.profile'); 
    Route::get('/fees', [StudentDashhboard::class, 'fee_list'])->name('dashboard.fee_list'); 
    Route::put('/update_password', [StudentDashhboard::class, 'update_password'])->name('update_password');
    
    Route::get('/homework', [StudentDashhboard::class, 'homework'])->name('homework'); 
    Route::post('/homework', [StudentDashhboard::class, 'homeworkStore'])->name('homework'); 
    Route::get('/assignment', [StudentDashhboard::class, 'assignment'])->name('assignment'); 
    Route::post('/assignment', [StudentDashhboard::class, 'assignmentStore'])->name('assignment'); 
    Route::get('/pdf/{filename}',[StudentDashhboard::class ,'fileOpen'])->name('assignment.pdf.show');
    Route::get('/homework/{filename}',[StudentDashhboard::class ,'homeworkfileOpen'])->name('home_work.pdf.show');
    
});


?>