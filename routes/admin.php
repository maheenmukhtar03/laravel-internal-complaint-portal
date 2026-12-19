<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\RolesController;
use App\Http\Controllers\Backend\PermissionsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Controllers','middleware' => ['auth.role.base']], function()
{
    #File upload
    Route::post('/upload-ticket-files', 'Frontend\ManageFileController@uploadComplaintFiles')->name('upload.complaint.files');
    #remove File
    Route::delete('/remove-ticket-files/{file}', 'Frontend\ManageFileController@removecomplaintFiles')->name('remove.complaint.files');

});


Route::group(['namespace' => 'App\Http\Controllers\Backend','prefix' => config('constants.admin_url_prefix')], function()
{
    /**
     * Home Routes
     */

    Route::group(['middleware' => ['guest']], function() {

        /**
         * Login Routes
         */
        Route::get('/login', 'LoginController@show')->name('login.show');
        Route::post('/login', 'LoginController@login')->name('login.perform');

    });

    Route::group(['middleware' => ['auth', 'permission','log.admin']], function() {
        /**
         * Logout Routes
         */
        Route::get('/logout', 'LogoutController@perform')->name('logout.perform');
        Route::get('/', 'HomeController@index')->name('home.index');
        Route::post('/get-graph-data', 'HomeController@getComplaintsGraphData')->name('complaints.graph.data');
        Route::post('/get-count-data', 'HomeController@getCountData')->name('get.count.data');
        Route::get('/chart-data', 'HomeController@getDashboardData')->name('get.dashboard.data');
       
        /**
         * User Routes
         */
        Route::group(['prefix' => 'users'], function() {
            Route::get('/', 'UsersController@index')->name('users.index');
            Route::get('/create', 'UsersController@create')->name('users.create');
            Route::post('/create', 'UsersController@store')->name('users.store');
            Route::get('/{user}/show', 'UsersController@show')->name('users.show');
            Route::get('/{user}/edit', 'UsersController@edit')->name('users.edit');
            Route::patch('/{user}/update', 'UsersController@update')->name('users.update');
            Route::delete('/{user}/delete', 'UsersController@destroy')->name('users.destroy');
        });

        Route::resource('roles', RolesController::class);
        Route::resource('permissions', PermissionsController::class);

        // Complaints
        Route::group(['prefix' => 'tickets'], function() {
            Route::get('/', 'ComplaintController@index')->name('complaints.index');
            Route::delete('/{complaintId}/delete', 'ComplaintController@destroy')->name('complaints.destroy');
            Route::get('/{complaintId}/show', 'ComplaintController@show')->name('complaints.show');
            Route::get('/create', 'ComplaintController@create')->name('complaints.create.form');
            Route::post('/store', 'ComplaintController@store')->name('backend.complaints.store');
            Route::get('{complaint}/follow-up/', 'ComplaintController@followUp')->name('complaints.follow.up');
            Route::post('{complaint}/follow-up', 'ComplaintController@followUpSaved')->name('complaints.follow.up.saved');
            Route::delete('/{complaintFollowUp}/delete-follow-up', 'ComplaintController@followUpDestroy')->name('follow.up.Destroy');
        });

        //profile
        Route::group(['prefix' => 'profile'], function() {
            Route::get('/', 'ProfileController@index')->name('profile.index');
            Route::post('/update', 'ProfileController@update')->name('profile.update');
            Route::post('/remove-image', 'ProfileController@removeImage')->name('profile.remove.image');
        });



            //Categories
        Route::group(['prefix' => 'categories'], function() {
            Route::get('/', 'CategoryController@index')->name('categories.index');
            Route::delete('/{categoryId}/delete', 'CategoryController@destroy')->name('categories.destroy');
            // Route::get('/{categoryId}/show', 'CategoryController@show')->name('categories.show');
            Route::get('/{categoryId}/edit-form', 'CategoryController@editForm')->name('categories.editForm');
            Route::post('/edit', 'CategoryController@edit')->name('categories.edit');
            Route::get('/add-category-form', 'CategoryController@addForm')->name('categories.addForm');
            Route::post('/add-category', 'CategoryController@createCategory')->name('categories.create');
        });


        //Complainants
        Route::group(['prefix' => 'employees'], function() {
            Route::get('/', 'ComplainantController@index')->name('complainants.index');
            Route::get('/{complainant}/show', 'ComplainantController@show')->name('complainants.show');
            Route::delete('/{complainant}/delete', 'ComplainantController@destroy')->name('complainants.destroy');
            Route::get('/{complainant}/edit', 'ComplainantController@edit')->name('complainants.edit');
            Route::patch('/{complainant}/update', 'ComplainantController@update')->name('complainants.update');
        });

        //Complaint Status
        Route::group(['prefix' => 'ticket-status'], function() {
            Route::get('/','ComplaintStatusController@index')->name('complaints.status.index');
            Route::delete('/{complaintStatus}/delete', 'ComplaintStatusController@destroy')->name('complaints.status.destroy');
            Route::get('/createForm', 'ComplaintStatusController@addComplaintStatusForm')->name('complaints.status.form');
            Route::post('/create', 'ComplaintStatusController@create')->name('complaints.status.create');
            Route::get('/{complaintStatus}/edit', 'ComplaintStatusController@edit')->name('complaints.status.edit');
            Route::post('/{complaintStatus}/update', 'ComplaintStatusController@update')->name('complaints.status.update');
        });

        #Configurations
        Route::get('/configurations','ConfigurationController@form')->name('configurations.form');
        Route::post('/configuration','ConfigurationController@save')->name('configurations.save');

        #change-password
        Route::get('/change-password', 'ChangePasswordController@showChangeForm')->name('admin.password.change.form');
        Route::post('/change-password', 'ChangePasswordController@changePassword')->name('admin.change.password.perform');
        
        #Logs
        Route::get('/logs', 'LogController@index')->name('logs.index');

        //import
        Route::group(['prefix' => 'import'], function() {
            Route::get('/complainant', 'ComplainantController@importComplainantFrom')->name('import.complainant.from');
            Route::post('/complainant', 'ComplainantController@importComplainant')->name('import.complainant');
        });

        //export
        Route::group(['prefix' => 'export'], function() {
            Route::get('/employees', 'ComplainantController@export')->name('complainants.export');
        });
    
    });

    

    //suggestion
    // Route::group(['prefix' => 'suggestion'], function() {
    //     Route::get('/', 'SuggestionController@index')->name('suggestion.index');
    //     Route::get('{suggestion}/show','SuggestionController@show')->name('suggestion.show');
    // });


});

