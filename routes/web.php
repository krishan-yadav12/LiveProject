<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\AuthController;


require base_path('routes/Admin.php');


Route::get('/' , [HomeController::class, 'home'])->name('User.home');
Route::get('About' , [HomeController::class, 'About'])->name('User.About');
Route::get('Gallery' , [HomeController::class, 'Gallery'])->name('User.Gallery');
Route::get('GalleryProject/{id}' , [HomeController::class, 'GalleryProject'])->name('User.GalleryProject');
Route::get('Career' , [HomeController::class, 'Career'])->name('User.Career');
Route::get('Contact' , [HomeController::class, 'Contact'])->name('User.Contact');
Route::post('GetContact' , [HomeController::class, 'GetContact'])->name('User.GetContact');
Route::get('Servay' , [HomeController::class, 'Servay'])->name('User.Servay');
Route::get('Architecture' , [HomeController::class, 'Architecture'])->name('User.Architecture');
Route::get('Budget' , [HomeController::class, 'Budget'])->name('User.Budget');
Route::get('BuildingConstructio' , [HomeController::class, 'BuildingConstructio'])->name('User.BuildingConstructio');
Route::get('Kitchen' , [HomeController::class, 'Kitchen'])->name('User.Kitchen');
Route::get('PMC' , [HomeController::class, 'PMC'])->name('User.PMC');
Route::get('BuildingMaterials' , [HomeController::class, 'BuildingMaterials'])->name('User.BuildingMaterials');
Route::get('FalseCeiling' , [HomeController::class, 'FalseCeiling'])->name('User.FalseCeiling');
Route::get('HomeLoan' , [HomeController::class, 'HomeLoan'])->name('User.HomeLoan');
Route::get('Search' , [AuthController::class , 'Search'])->name('User.Search');
Route::get('StructureDesign' , [HomeController::class , 'StructureDesign'])->name('User.StructureDesign');
Route::get('SitePlan' , [HomeController::class , 'SitePlan'])->name('User.SitePlan');
Route::get('InteriorDesign' , [HomeController::class , 'InteriorDesign'])->name('User.InteriorDesign');
Route::get('FrontElevation' , [HomeController::class , 'FrontElevation'])->name('User.FrontElevation');
Route::get('DDesign' , [HomeController::class , 'DDesign'])->name('User.DDesign');
Route::get('Residential/{id}' , [HomeController::class , 'Residential'])->name('User.Residential');
Route::get('cityproduct/{id}' , [HomeController::class , 'cityproduct'])->name('User.cityproduct');
Route::get('statusallprojects' , [HomeController::class , 'statusallprojects'])->name('User.statusallprojects');
Route::get('Register' , [AuthController::class, 'Register'])->name('User.Register');
Route::post('GetRegister' , [AuthController::class, 'GetRegister'])->name('User.GetRegister');
Route::get('Login' , [AuthController::class , 'Login'])->name('User.Login');
Route::post('GetLogin' , [AuthController::class , 'GetLogin'])->name('User.GetLogin');
Route::post('UserEmail' , [HomeController::class , 'UserEmail'])->name('User.UserEmail');
   


Route::middleware(['User'])->group(function () {
Route::post('Logout' , [AuthController::class, 'Logout'])->name('User.Logout');

});