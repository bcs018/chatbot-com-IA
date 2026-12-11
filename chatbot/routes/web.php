<?php

use App\Http\Controllers\BotController;
use App\Http\Controllers\CadastroController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function(){
    Route::prefix('/dashboard')->group(function(){
        Route::resource('/empresa', EmpresaController::class)->middleware(AdminMiddleware::class);
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/bots', BotController::class);
        // Route::resource('/usuario', UserController::class);
        Route::resource('/documento', DocumentoController::class);
        Route::post('/bots/instalar-no-site/list', [DashboardController::class, 'listBots']);

    }); 
});
    
Route::resource('/usuario'      , UserController::class);
Route::get('/cadastre-se'       , [HomeController::class, 'create'])->name('cadastrese');
Route::get('/cadastro'          , [CadastroController::class, 'planos'])->name('cadastro.planos');
Route::post('/cadastro/plano'   , [CadastroController::class, 'selecionarPlano'])->name('cadastro.plano');
Route::get('/cadastro/dados'    , [CadastroController::class, 'dados'])->name('cadastro.dados');
Route::post('/cadastro/dados'   , [CadastroController::class, 'salvarDados'])->name('cadastro.salvarDados');
Route::get('/cadastro/sucesso'  , [CadastroController::class, 'sucesso'])->name('cadastro.sucesso');
Route::get('/cadastro/expirado' , [CadastroController::class, 'expirado'])->name('cadastro.expirado');
Route::get('/cadastro/cancelado', [CadastroController::class, 'cancelado'])->name('cadastro.cancelado');

Route::get('/login'  , [LoginController::class, 'index'])->name('login');
Route::post('/login' , [LoginController::class, 'login'])->name('loginPost');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/teste', function(){
    return view('teste.index');
});