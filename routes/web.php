<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::group(['namespace' => 'App\Http\Controllers\Frontend\Auth', 'middleware' => ['complainant.guest:complainant']], function () {
    #signin
    Route::get('/', 'SigninController@signinForm')->name('signin.show');
    Route::post('/login', 'SigninController@signin')->name('signin.perform');

});

Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'middleware' => ['complainant.auth:complainant','force.password.change']], function () {
    #complaints
    Route::group(['prefix' => 'complaints'], function () {
        Route::get('/', 'ComplaintController@index')->name('complaints');
        Route::get('/create', 'ComplaintController@create')->name('complaints.create');
        Route::post('/create', 'ComplaintController@store')->name('complaints.store');
        Route::get('/{complaintId}/show', 'ComplaintController@show')->name('my.complaints.show');

    });

    #File upload
    Route::post('/upload-ticket-files', 'ManageFileController@uploadComplaintFiles')->name('upload.complaint.files');
    #remove File
    Route::delete('/remove-ticket-files/{file}', 'ManageFileController@removecomplaintFiles')->name('remove.complaint.files');

    #categories
    Route::post('sub-categories', 'CategoryController@subCategories')->name('sub.categories');

});

Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'middleware' => ['complainant.auth:complainant']], function () {

    #change-password
    Route::get('/change-password', 'ChangePasswordController@showChangeForm')->name('password.change.form');
    Route::post('/change-password', 'ChangePasswordController@changePassword')->name('change.password.perform');

    #signout
    Route::get('/logout', 'SignoutController@signout')->name('signout.perform');

});

//profile
Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'middleware' => ['complainant.auth:complainant']], function () {
    Route::group(['prefix' => 'profile'], function() {
        Route::get('/', 'ProfileController@index')->name('complainant.profile.index');
        Route::post('/update', 'ProfileController@update')->name('complainant.profile.update');
        Route::post('/remove-image', 'ProfileController@removeImage')->name('complainant.profile.remove.image');
    });
});

//suggestion
// Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'middleware' => ['complainant.auth:complainant']], function () {
//     Route::group(['prefix' => 'suggestion'], function() {
//         Route::get('/create', 'SuggestionController@addSuggestionForm')->name('complainant.suggestion.form');
//         Route::post('/create', 'SuggestionController@addSuggestionPerform')->name('complainant.suggestion.perform');
//     });
// });
