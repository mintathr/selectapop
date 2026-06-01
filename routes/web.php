<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Audience\TicketController;
use App\Http\Controllers\PddiktiController;
use App\Http\Controllers\Sysadmin\AdmTicketController;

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
Route::get('/cari-dosen', [PddiktiController::class, 'index'])->name('index.dosen');
Route::get('/cari-dosen-api', [PddiktiController::class, 'cariDosen'])->name('cari_dosen');


Route::get('/template', function () {
    return view('index_template');
})->name('index_template');

Route::get('/', function () {
    return view('audience.index');
})->name('welcome');
Route::get('/booking', function () {
    return view('audience.book_ticket');
})->name('welcome');
Route::get('/bookingSuccess', function () {
    return view('audience.book_ticket_success');
})->name('welcome');
Route::get('/verifikasiTicket', function () {
    return view('audience.verifikasi_ticket');
})->name('welcome');

Route::get('login', function () {
    return view('auth.login');
})->name('login');



Route::get('home', [HomeController::class, 'index'])->name('home');
Route::get('presale', [TicketController::class, 'create'])->name('tiket.presale');
Route::post('presale', [TicketController::class, 'store'])->name('tiket.presale.store');
Route::get('presale/booked/{ticket:booked_code}', [TicketController::class, 'codeBook'])->name('tiket.presale.codebook');
Route::get('presale/ticket/show', [TicketController::class, 'showTicket'])->name('tiket.presale.verifikasi');
Route::patch('presale/show-ticket/{ticket}', [TicketController::class, 'checkinTicket'])->name('tiket.presale.checkin');


Auth::routes();

//Route::get('home', [HomeController::class, 'handleAdmin'])->name('home');
/*Route::get('checkin', [AdmTicketController::class, 'checkin'])->name('checkin');
Route::get('autocomplete', [AdmTicketController::class, 'autocomplete'])->name('autocomplete');
Route::patch('home/{ticket:ticket_number}', [AdmTicketController::class, 'validasi'])->name('ticket.validasi');*/



Route::get('changePassword', [ChangePasswordController::class, 'index'])->name('changePassword');
Route::post('changePassword', [ChangePasswordController::class, 'changePassword']);
Route::get('changePasswordExp', [ChangePasswordController::class, 'show'])->name('changePasswordExp');
Route::post('changePasswordExp', [ChangePasswordController::class, 'changePasswordExp']);


############# THIS IS ADMIN #############
Route::prefix('admins')->group(function () {
    Route::group(['middleware' => 'admin'], function () {
        Route::get('home', [HomeController::class, 'handleAdmin'])->name('admin');
        Route::get('ticket', [AdmTicketController::class, 'index'])->name('adm.ticket');
        Route::get('verifikasi-pembayaran', [AdmTicketController::class, 'verifikasiPembayaran'])->name('adm.verifikasi.pembayaran');
        Route::patch('verifikasi-pembayaran/{ticket}', [AdmTicketController::class, 'accVerifikasiPembayaran'])->name('adm.verifikasi.pembayaranAcc');
    });
});
