<?php
use App\Http\Controllers\Admin\DeshbourdController;

Route::prefix('Admin')->group(function(){


Route::get('Login' , [DeshbourdController::class, 'Login'])->name('Admin.Login');
Route::post('GetLogin' , [DeshbourdController::class, 'GetLogin'])->name('Admin.GetLogin');

Route::middleware(['Admin'])->group(function () {

Route::get('Deshbourd' , [DeshbourdController::class, 'Deshbourd'])->name('Admin.Deshbourd');
Route::get('Service' , [DeshbourdController::class, 'Service'])->name('Admin.Service');
Route::post('GetService' , [DeshbourdController::class, 'GetService'])->name('Admin.GetService');
Route::get('DeleteService/{id}' , [DeshbourdController::class, 'DeleteService'])->name('Admin.DeleteService');
Route::get('EditService/{id}' , [DeshbourdController::class, 'EditService'])->name('Admin.EditService');
Route::get('Project' , [DeshbourdController::class, 'Project'])->name('Admin.Project');
Route::post('GetProject' , [DeshbourdController::class, 'GetProject'])->name('Admin.GetProject');
Route::get('ProjectEdit/{id}' , [DeshbourdController::class, 'ProjectEdit'])->name('Admin.ProjectEdit');
Route::get('category' , [DeshbourdController::class, 'category'])->name('Admin.category');
Route::post('Getcategory' , [DeshbourdController::class, 'Getcategory'])->name('Admin.Getcategory');
Route::get('DeleteProject/{id}' , [DeshbourdController::class, 'DeleteProject'])->name('Admin.DeleteProject');
Route::get('CityCategory' , [DeshbourdController::class, 'CityCategory'])->name('Admin.CityCategory');
Route::post('Getcitycategory' , [DeshbourdController::class, 'Getcitycategory'])->name('Admin.Getcitycategory');
Route::get('Deletecitycategory/{id}' , [DeshbourdController::class, 'Deletecitycategory'])->name('Admin.Deletecitycategory');
Route::get('CityProject' , [DeshbourdController::class, 'CityProject'])->name('Admin.CityProject');
Route::get('EditCityProject/{id}' , [DeshbourdController::class, 'EditCityProject'])->name('Admin.EditCityProject');
Route::post('NowUpdateCityProject', [DeshbourdController::class, 'NowUpdateCityProject'])->name('Admin.NowUpdateCityProject');

Route::post('GetCityProject' , [DeshbourdController::class, 'GetCityProject'])->name('Admin.GetCityProject');
Route::get('DeleteCityProject/{id}' , [DeshbourdController::class, 'DeleteCityProject'])->name('Admin.DeleteCityProject');
Route::get('DeleteCategory/{id}' , [DeshbourdController::class, 'DeleteCategory'])->name('Admin.DeleteCategory');
Route::get('StatusCategory' , [DeshbourdController::class, 'StatusCategory'])->name('Admin.StatusCategory');
Route::post('GetStatusCategory' , [DeshbourdController::class, 'GetStatusCategory'])->name('Admin.GetStatusCategory');
Route::get('StatusProject' , [DeshbourdController::class, 'StatusProject'])->name('Admin.StatusProject');
Route::post('GetStatusProject' , [DeshbourdController::class, 'GetStatusProject'])->name('Admin.GetStatusProject');
Route::get('EditStatusProject/{id}' , [DeshbourdController::class, 'EditStatusProject'])->name('Admin.EditStatusProject');
Route::post('UpdateStatusProject' , [DeshbourdController::class, 'UpdateStatusProject'])->name('Admin.UpdateStatusProject');
Route::get('DeleteStatus/{id}' , [DeshbourdController::class, 'DeleteStatus'])->name('Admin.DeleteStatus');
Route::post('UpdateService' , [DeshbourdController::class, 'UpdateService'])->name('Admin.UpdateService');
Route::get('Clients' , [DeshbourdController::class, 'Clients'])->name('Admin.Clients');
Route::get('DeleteClients/{id}' , [DeshbourdController::class, 'DeleteClients'])->name('Admin.DeleteClients');
Route::post('GetClients' , [DeshbourdController::class, 'GetClients'])->name('Admin.GetClients');
Route::get('GetClients' , [DeshbourdController::class, 'GetClients'])->name('Admin.GetClients');
Route::get('Enquiries/{id}' , [DeshbourdController::class, 'Enquiries'])->name('Admin.Enquiries');
Route::post('NowUpdateProduct', [DeshbourdController::class, 'NowUpdateProduct'])->name('Admin.NowUpdateProduct');





Route::post('Logout' , [DeshbourdController::class, 'Logout'])->name('Admin.Logout');
});
});