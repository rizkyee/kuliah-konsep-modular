<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerUtama;


Route::controller(\App\Http\Controllers\ControllerUtama::class)->group(function () {
   Route::get('/', 'beranda')->name('beranda');
   Route::get('/pasaran', 'pasaran')->name('formpasaran');
   Route::get('/zodiak', 'zodiak')->name('zodiak-calkulate');
   Route::get('/about', 'about')->name('about');
   Route::get('/arron', 'arron')->name('arron');
   Route::get('/buku', 'buku')->name('buku');
   Route::post('/tambahbuku', 'tambahBuku')->name('tambahbuku');
   Route::post('/filterbuku', 'filterBuku')->name('filterbuku');
   Route::post('/updatebuku', 'updateBuku')->name('updatebuku');
   Route::post('/deletebuku', 'deleteBuku')->name('deletebuku');

});
Route::get('/tes500', function () {
    abort(500, "Server Error!");
});
