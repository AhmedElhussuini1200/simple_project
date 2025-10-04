<?php

use App\Http\Controllers\Dashboard\OffersController;
use App\Http\Controllers\Dashboard\ReportsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use PHPUnit\Framework\Attributes\Group;


Route::get('/', "DashboardController@index")->name('index');
Route::get('/chart', "DashboardController@chart")->name('chart');
Route::get('/most-popular-providers', "DashboardController@getMostPopularProviders")->name('most-popular-providers');
Route::get('/all-missions-status', "DashboardController@allMissionsStatus")->name('all-missions-status');
/* begin Delete And restore */
Route::delete("admins/delete-selected", "AdminController@deleteSelected");
Route::get("admins/restore-selected", "AdminController@restoreSelected");
Route::delete("cities/delete-selected", "CityController@deleteSelected");
Route::get("cities/restore-selected", "CityController@restoreSelected");
Route::get("neighborhood/restore-selected", "NeighborhoodController@restoreSelected");
Route::delete("neighborhood/delete-selected", "NeighborhoodController@deleteSelected");
Route::get("sectors/restore-selected", "SectorController@restoreSelected");
Route::delete("sectors/delete-selected", "SectorController@deleteSelected");
Route::get("districts/restore-selected", "DistrictsController@restoreSelected");
Route::delete("districts/delete-selected", "DistrictsController@deleteSelected");
Route::get("municipalities/restore-selected", "MunicipalitiesController@restoreSelected");
Route::delete("municipalities/delete-selected", "MunicipalitiesController@deleteSelected");

Route::get("warehouses/restore-selected", "WarehouseController@restoreSelected");
Route::delete("warehouses/delete-selected", "WarehouseController@deleteSelected");

Route::get("unites/restore-selected", "UnitController@restoreSelected");
Route::delete("unites/delete-selected", "UnitController@deleteSelected");


Route::get("contractItems/restore-selected", "ContractItemController@restoreSelected");
Route::delete("contractItems/delete-selected", "ContractItemController@deleteSelected");

Route::get("license_types/restore-selected", "LicenseController@restoreSelected");
Route::delete("license_types/delete-selected", "LicenseController@deleteSelected");




Route::get("missions/restore-selected", "MissionController@restoreSelected");
Route::delete("missions/delete-selected", "MissionController@deleteSelected");



Route::resource('users', 'UserController');
Route::resource('admins', 'AdminController');

Route::resource('cities', 'CityController');
Route::resource('municipalities', 'MunicipalitiesController');
Route::resource('districts', 'DistrictsController');
Route::resource('neighborhood', 'NeighborhoodController');
Route::resource('sectors', 'SectorController');
Route::resource('companies', 'CompaniesController');
Route::resource('contracts', 'ContractController');
Route::resource('contract_types', 'ContractTypesController');
Route::resource('status', 'StatusController');
Route::resource('warehouses', 'WarehouseController');
Route::resource('unites', 'UnitController');
Route::resource('contractItems', 'ContractItemController');
Route::resource('license_types', 'LicenseController');
Route::resource('priorities','PriorityController');
Route::resource('categories','CategoryController');

//


Route::resource('missions', 'MissionController');


Route::get('profile-info', 'ProfileController@profileInfo')->name('profile-info');
Route::put('update-profile-info', 'ProfileController@updateProfileInfo')->name('update-profile-info');
Route::put('update-profile-email', 'ProfileController@updateProfileEmail')->name('update-profile-email');
Route::put('update-profile-password', 'ProfileController@updateProfilePassword')->name('update-profile-password');
Route::get('/change-theme-mode/{mode}', 'SettingController@changeThemeMode')->name('change-mode');
Route::get('/language/{lang}', function (Request $request) {
    session()->put('locale', $request->lang);
    return redirect()->back();
})->name('change-language');



// offers



Route::get('/offer/{user_id}', [OffersController::class, 'userOffers']);



/**  ====================NOTIFICATIONS======================  **/

Route::post('/save-token', 'NotificationController@saveToken')->name('save-token');
Route::post('/send-notification', 'NotificationController@sendNotification')->name('send.notification');
Route::get('notifications/{id}/mark_as_read', 'NotificationController@markAsRead')->name('notifications.mark_as_read');
Route::get('notifications/{type}/load-more/{next}', 'NotificationController@loadMore')->name('notifications.load_more');
Route::get('notifications/mark-all-as-read', 'NotificationController@markAllAsRead')->name('notifications.mark_all_as_read');

/**  ====================SETTINGS======================  **/
Route::prefix('settings')->name('settings.')->group(function () {
    Route::resource('/', 'SettingController');
    Route::resource('roles', 'RoleController');
    Route::get('role/{role}/admins', 'RoleController@admins');
});

Route::get("calculate-total", "TaxTransferController@calculateTotal");
Route::get("with-drawal-total", "UserTransactionController@withdrawalTotal");
Route::get('trash/{modelName}/{id}/restore', 'TrashController@restore')->name('trash.restore');
