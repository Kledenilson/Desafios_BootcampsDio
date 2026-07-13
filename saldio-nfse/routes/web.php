<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NfseController;
use App\Http\Controllers\MeiController;

// Web Application Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

// NFS-e Issuing and Historic Routes
Route::get('/nfses', [NfseController::class, 'index'])->name('nfse.index');
Route::get('/nfses/nova', [NfseController::class, 'create'])->name('nfse.create');
Route::post('/nfses/salvar', [NfseController::class, 'store'])->name('nfse.store');
Route::get('/nfses/{nfse}', [NfseController::class, 'show'])->name('nfse.show');
Route::get('/nfses/{nfse}/xml', [NfseController::class, 'downloadXml'])->name('nfse.downloadXml');
Route::get('/nfses/{nfse}/json', [NfseController::class, 'downloadJson'])->name('nfse.downloadJson');
Route::post('/nfses/{nfse}/cancelar', [NfseController::class, 'cancel'])->name('nfse.cancel');

// MEI Profile Configuration Routes
Route::get('/configuracoes-mei', [MeiController::class, 'edit'])->name('mei.edit');
Route::post('/configuracoes-mei/salvar', [MeiController::class, 'update'])->name('mei.update');
