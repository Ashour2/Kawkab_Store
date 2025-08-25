<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\NormalUserController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('news.parent');
});

Route::prefix('cms/')->middleware('guest')->group(function () {

    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('view.login');
    Route::post('login', [UserAuthController::class, 'login']);
});


Route::prefix('cms/ralek')->middleware('auth:admin')->group(function () {
    Route::view('parent', 'cms.parent');
    Route::view('', 'cms.home')->name('mainPage');
    Route::get('logout', [UserAuthController::class, 'logout'])->name('view.logout');

    Route::resource('admins', AdminController::class);
    Route::post('admins-update/{id}', [AdminController::class, 'update'])->name('admins-update');

    Route::resource('normalUsers', NormalUserController::class);
    Route::post('normalUsers-update/{id}', [NormalUserController::class, 'update'])->name('normalUsers-update');

    Route::resource('categories', CategoryController::class);
    Route::post('categories-update/{id}', [CategoryController::class, 'update'])->name('categories-update');

    Route::resource('videos', VideoController::class);

    Route::resource('images', ImageController::class);

    Route::resource('sliders', SliderController::class);
    Route::post('sliders-update/{id}', [SliderController::class, 'update'])->name('sliders-update');

    Route::resource('contacts', ContactController::class);
    // Route::get('contact' , [HomeController::class , 'showContact'])->name('view.contact');
    // Route::post('contacts' , [HomeController::class , 'storeContact'])->name('contacts');


    Route::get('changePassword', [UserAuthController::class, 'changePassword'])->name('changePassword');
    Route::post('updatePassword', [UserAuthController::class, 'updatePassword'])->name('updatePassword');

});
Route::prefix('home')->group(function(){
    Route::get('' , [HomeController::class , 'index'])->name('view.index');
    Route::get('all/{id}' , [HomeController::class , 'allNews'])->name('view.all');
    Route::get('det/{id}' , [HomeController::class , 'detailes'])->name('view.det');
    Route::get('contact' , [HomeController::class , 'showContact'])->name('view.contact');
    Route::post('contacts' , [HomeController::class , 'storeContact'])->name('contacts');
    Route::post('commentts' , [HomeController::class , 'storeComment'])->name('commentts');
    Route::get('allVideos' , [HomeController::class , 'allVideos'])->name('allVideos');
});
Route::view('temp','news.temp');
// om terminal ***///..  composer require doctrine/dbal
//عشان تقدر ت ضيف ةتحذف اعمدى
