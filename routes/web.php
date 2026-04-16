<?php

use App\NtcLandMobile;
use Illuminate\Support\Facades\DB;


 
Route::get('/tests', function() {
	return view('test');
});

Route::post('/rlms/transfer-selected-to-roc', 'RlmController@transferSelectedToRoc')->name('rlms.transferSelectedToRoc');


//PDF for Printing 
Route::post('/rlms/update-multiple', 'RlmController@updateMultiple');

Route::get('/purchase/amateur/{purchase}/pdf', 'GeneratePdfController@amateurPurchase');
Route::post('/rlms/search-or-number', 'RlmController@searchByOrNumber')->name('rlms.search');
Route::post('/rlms/update-multiple', 'RlmController@updateMultiple')->name('rlms.updateMultiple');



Route::post('/rsl/search-or-number', 'RslController@searchByOrNumber')->name('rsl.search');
Route::post('/rsl/update-multiple', 'RslController@updateMultiple')->name('rsl.updateMultiple'); 


//Settings

Route::get('/settings', 'SettingsController@index');
Route::patch('/settings', 'SettingsController@update');

//Aircraft Print
Route::get('/aircraft/{aircraft}/l120/pdf', 'GeneratePdfController@aircraftPdf');



Route::get('/land-mobiles/{mobile}/pdf', 'GeneratePdfController@rsl');

Route::get('/mobile-phones/{mobilePhone}/pdf', 'GeneratePdfController@mobilePhone');
Route::get('/mobile-phones/{mobilePhone}/back-pdf', 'GeneratePdfController@mobilePhonePrintBack');


 
Route::get('/pdf-back', 'GeneratePdfController@printBack');

Route::get('/ships/{ship}/pdf', 'GeneratePdfController@shipPdf');

Route::get('/rlms/{rlm}/l120/pdf', 'GeneratePdfController@rlmL120Pdf');
Route::get('/rlms/{rlm}/l360/pdf', 'GeneratePdfController@rlmL360Pdf');
Route::get('/rlms/{rlm}/l3110/pdf', 'GeneratePdfController@rlmL3110Pdf');
Route::get('/rlms/{rlm}/l3210/pdf', 'GeneratePdfController@rlmL3210Pdf');
Route::get('/rlms/{rlm}/g3020/pdf', 'GeneratePdfController@rlmG3020Pdf');

Route::get('/roc/srop/{roc}/l360/pdf', 'GeneratePdfController@rocSropL360Pdf');
Route::get('/roc/rmap/{roc}/l360/pdf', 'GeneratePdfController@rocRmapL360Pdf');
Route::get('/roc/rmap/{roc}/g3020/pdf', 'GeneratePdfController@rocRmapG3020Pdf');
Route::get('/roc/srop/{roc}/l120/pdf', 'GeneratePdfController@rocSropL120Pdf');
Route::get('/roc/srop/{roc}/l3210/pdf', 'GeneratePdfController@rocSropL13210Pdf');
Route::get('/roc/rmap/{roc}/l3110/pdf', 'GeneratePdfController@rocRmapL13110Pdf');
Route::get('/roc/{roc}/l3210/pdf', 'GeneratePdfController@rocL13210Pdf');
Route::get('/roc/rmap/{roc}/l3210/pdf', 'GeneratePdfController@rocRmapL13210Pdf');
Route::get('/roc/rmap/{roc}/l120/pdf', 'GeneratePdfController@rocRmapL120Pdf');
Route::get('/roc/1rtg/{roc}/l3210/pdf', 'GeneratePdfController@roc1RTGL13210Pdf');
Route::get('/roc/rtg/{roc}/l3110/pdf', 'GeneratePdfController@rocRTGL13110Pdf');
Route::get('/roc/rtg/{roc}/l360/pdf', 'GeneratePdfController@rocRTGL360Pdf');
Route::get('/roc/rtg/{roc}/g3020/pdf', 'GeneratePdfController@rocRTGG3020Pdf');
Route::get('/roc/rtg/{roc}/l121/pdf', 'GeneratePdfController@rocRTGL121Pdf');
Route::get('/roc/phn/{roc}/l121/pdf', 'GeneratePdfController@rocPhnl121Pdf');
Route::get('/roc/phn/{roc}/l360/pdf', 'GeneratePdfController@rocPhnl360Pdf');
Route::get('/roc/phn/{roc}/l3110/pdf', 'GeneratePdfController@rocPhnl3110Pdf');
Route::get('/roc/phn/{roc}/g3020/pdf', 'GeneratePdfController@rocPhng3020Pdf');
Route::get('/roc/srop/{roc}/g3020/pdf', 'GeneratePdfController@rocSropg3020Pdf');
Route::get('/roc/srop/{roc}/l3110/pdf', 'GeneratePdfController@rocSropl3110Pdf');

Route::get('/amateur/{amateur}/pdf', 'GeneratePdfController@amateurPrinting');



Route::get('/roc/groc/{roc}/l3210/pdf', 'GeneratePdfController@grocL3210');
Route::get('/roc/groc/{roc}/l360/pdf', 'GeneratePdfController@grocL360');
Route::get('/roc/groc/{roc}/l121/pdf', 'GeneratePdfController@grocL121');
Route::get('/roc/groc/{roc}/l3110/pdf', 'GeneratePdfController@grocl3110');
Route::get('/roc/groc/{roc}/g3020/pdf', 'GeneratePdfController@grocG3020');

Route::get('/mobile-phones/{mobilePhone}/pdf', 'GeneratePdfController@mobilePhone');

//
Route::get('/purchase/{purchase}/pdf', 'GeneratePdfController@purchase');

//WDN
Route::get('/wdn/{wdn}/pdf', 'GeneratePdfController@wdn');


Route::get('/', function () {

	return view('auth.login');
});





Auth::routes();


	Route::group(['middleware' => 'auth'], function(){
		Route::get('/home', 'HomeController@index')->name('home'); 

		//users

		Route::get('/users', 'UsersController@index');
		Route::post('/users', 'UsersController@store');
		Route::get('/users/{user}/edit', 'UsersController@edit');
		Route::patch('/users/{user}', 'UsersController@update');

		// Land Mobile RSL Lists
		Route::get('/', 'DashboardController@index');

		Route::get('/rsl', 'RslController@index')->name('rsl.index');
		Route::get('/land-mobiles/{rsl}/view', 'RslController@show');
		Route::get('/land-mobiles/{rsl}/process', 'RslController@process')->name('land-mobiles.process');
		Route::patch('/land-mobiles/{rsl}', 'RslController@update');
		Route::get('/land-mobiles/new-process', 'RslController@create');
		Route::post('/land-mobiles', 'RslController@store');
		Route::get('/land-mobiles/{rsl}/new2-process', 'RslController@new2');
		Route::patch('/land-mobiles/{rsl}/new2-process', 'RslController@new2Store'); 
		Route::delete('/land-mobiles/{rsl}', 'RslController@destroy')->name('land-mobiles.destroy'); 
		 
		//Mobile Phone
		Route::get('/mobile-phones', 'MobilesController@index')->name('mobile-phones.index');
		Route::get('/mobile-phones/{mobilePhone}/view', 'MobilesController@show');
		Route::get('/mobile-phones/{mobilePhone}/process', 'MobilesController@process')->name('mobile-phones.process');
		Route::patch('/mobile-phones/{mobilePhone}', 'MobilesController@update');
		Route::get('/mobile-phones/new-process', 'MobilesController@create');
		Route::post('/mobile-phones', 'MobilesController@store');
		Route::get('/mobile-phones/{mobilePhone}/new2-process', 'MobilesController@new2');
		Route::patch('/mobile-phones/{mobilePhone}/new2-process', 'MobilesController@new2Process');
		Route::delete('/mobile-phones/{mobilePhone}', 'MobilesController@destroy')->name('mobile-phones.destroy');


		//RLMS
		Route::get('/rlms', 'RlmController@index')->name('rlms.index');
		Route::get('/rlms/{rlm}/view', 'RlmController@show');
		Route::get('/rlms/{rlm}/process', 'RlmController@process')->name('rlm.process');
		Route::patch('/rlms/{processRlm}/process', 'RlmController@update');

		Route::post('/rlms/{rlm}/new2-process', 'RlmController@new2Store');
		Route::patch('/rlms/{rlm}/new2-process', 'RlmController@new2Update');

		Route::get('/rlms/{rlm}/new2-rlm', 'RlmController@new2Rlm')->name('new2-rlm.new2RlmProcess');



		Route::get('/rlms/{rlm}/new2-rlm-process', 'RlmController@new2RlmProcess')->name('new2-rlm-process.new2RlmProcess');

		Route::get('/rlms/new-process', 'RlmController@create');
		Route::post('/rlms', 'RlmController@store');
		Route::delete('/rlms/{rlm}', 'RlmController@destroy')->name('rlm.destroy');



		//Amateurs
		Route::get('/amateurs', 'AmateursController@index')->name('amateur.index');
		Route::get('/amateurs/{amateur}/view', 'AmateursController@show');
		Route::get('/amateurs/{amateur}/process', 'AmateursController@process')->name('amateurs.process');
		Route::patch('/amateur/{amateur}/process', 'AmateursController@update');
		Route::get('/amateur/{amateur}/new2-process', 'AmateursController@new2');
		Route::patch('/amateur/{amateur}/new2-process', 'AmateursController@new2Store');
		Route::get('/amateurs/{amateur}/new2-process-amateur', 'AmateursController@new2Process')->name('amateurs.new2Process');
		Route::get('/amateur/new-process', 'AmateursController@create');
		Route::post('/amateur', 'AmateursController@store');
		Route::delete('/amateur/{amateur}', 'AmateursController@destroy')->name('amateurs.destroy');


		//Ship
		Route::get('/ships', 'ShipController@index')->name('ships.index');
		Route::get('/ships/create', 'ShipController@create');
		Route::get('/ships/{ship}/view', 'ShipController@show');
		Route::post('/ships', 'ShipController@store');
		Route::get('/ships/{ship}/process', 'ShipController@process')->name('ships.process');
		Route::patch('/ships/{ship}', 'ShipController@update');
		Route::delete('/ships/{ship}', 'ShipController@destroy')->name('ships.destroy');


		//ROC
		Route::get('/roc', 'RocController@index')->name('roc.index');
		Route::get('/roc/{roc}/view', 'RocController@show');
		Route::get('/roc/{roc}/process', 'RocController@process')->name('roc.process');
		Route::patch('/roc/{roc}', 'RocController@update');
		Route::get('/roc/new-process', 'RocController@create');
		Route::post('/roc', 'RocController@store');

		Route::get('/roc/{roc}/new2-process', 'RocController@new2');

		Route::patch('/roc/{roc}/new2-process', 'RocController@new2Store');
		Route::delete('/roc/{roc}', 'RocController@destroy')->name('roc.destroy');

			//Purchase
		Route::get('/purchase', 'PurchaseController@index')->name('purchase.index');
		Route::get('/purchase/{purchase}/view', 'PurchaseController@show');
		Route::get('/purchase/{purchase}/process', 'PurchaseController@process')->name('purchase.process');
		Route::patch('/purchase/{purchase_id}', 'PurchaseController@update');
		Route::get('/purchase/new-process', 'PurchaseController@create');
		Route::post('/purchase', 'PurchaseController@store'); 
		Route::get('/purchase/{purchase}/new2-process', 'PurchaseController@new2'); 
		Route::patch('/purchase/duplicate/{purchase_id}', 'PurchaseController@new2Store'); 

		Route::delete('/purchase/{purchase}', 'PurchaseController@destroy')->name('purchase.destroy'); 

		//Aircraft 
		Route::get('/aircrafts', 'AircraftController@index')->name('aircraft.index');
		Route::get('/aircraft/{aircraft}/show', 'AircraftController@show');
		Route::get('/aircraft/{aircraft}/process', 'AircraftController@process')->name('aircraft.process');
		Route::patch('/aircraft/{aircraft}', 'AircraftController@update');
		Route::get('/aircraft/create', 'AircraftController@create');
		Route::post('/aircraft', 'AircraftController@store');
		Route::delete('/aircraft/{aircraft}', 'AircraftController@destroy')->name('aircraft.destroy');

		//WDN
		Route::get('/wdn', 'WdnController@index')->name('wdn.index');
		Route::get('/wdn/{wdn}/view', 'WdnController@show');
		Route::get('/wdn/{wdn}/process', 'WdnController@process')->name('wdn.process');
		Route::patch('/wdn/{wdn}', 'WdnController@update');
		Route::get('/wdn/create' ,'WdnController@create');
		Route::post('/wdn' ,'WdnController@store');
		Route::delete('/wdn/{wdn}' ,'WdnController@destroy')->name('wdn.destroy');



		Route::get('/land-mobile', 'ExportsController@landMobile')->name('landmobile.index');
		Route::get('/land-mobile/export', 'ExportsController@exportLandMobile')->name('landmobile.export');

 });
 

