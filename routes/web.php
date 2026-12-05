<?php

use App\Http\Controllers\Admin\TrimestreController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\AprendizImportController;
use App\Http\Controllers\AprendizQrController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FichaAprendizController;
use App\Http\Controllers\FichaController;
use App\Http\Controllers\FichaInstructorController;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\JustificacionReviewController;
use App\Http\Controllers\ReporteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'Aprendiz') {
        return redirect()->route('aprendices.mi-qr');
    }

    return redirect()->route('fichas.index');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        if (Auth::user()->role === 'Aprendiz') {
            return redirect()->route('aprendices.mi-qr');
        }

        return redirect()->intended('/fichas');
    }

    return back()->withErrors([
        'email' => 'Credenciales inválidas.',
    ])->onlyInput('email');
});

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/mi-qr', [AprendizQrController::class, 'show'])->name('aprendices.mi-qr');
    Route::get('/justificaciones', [JustificacionController::class, 'index'])->name('justificaciones.index');
    Route::post('/justificaciones/programada', [JustificacionController::class, 'storeProgramada'])->name('justificaciones.programada.store');
    Route::post('/justificaciones/no-programada', [JustificacionController::class, 'storeNoProgramada'])->name('justificaciones.no-programada.store');
    Route::get('/pendiente', fn () => view('auth.pendiente'))->name('pendiente');
    Route::get('/usuarios', [UserRoleController::class, 'index'])->name('admin.users.index');
    Route::patch('/usuarios/{user}/rol', [UserRoleController::class, 'update'])->name('admin.users.role');
    Route::get('/trimestres', [TrimestreController::class, 'index'])->name('admin.trimestres.index');
    Route::post('/trimestres', [TrimestreController::class, 'store'])->name('admin.trimestres.store');
    Route::get('/trimestres/{trimestre}/edit', [TrimestreController::class, 'edit'])->name('admin.trimestres.edit');
    Route::put('/trimestres/{trimestre}', [TrimestreController::class, 'update'])->name('admin.trimestres.update');
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::get('/fichas', [FichaController::class, 'index'])->name('fichas.index');
    Route::get('/fichas/create', [FichaController::class, 'create'])->name('fichas.create');
    Route::post('/fichas', [FichaController::class, 'store'])->name('fichas.store');
    Route::get('/fichas/{ficha}/edit', [FichaController::class, 'edit'])->name('fichas.edit');
    Route::put('/fichas/{ficha}', [FichaController::class, 'update'])->name('fichas.update');
    Route::get('/fichas/{ficha}/aprendices', [FichaAprendizController::class, 'index'])->name('fichas.aprendices.index');
    Route::post('/fichas/{ficha}/aprendices', [FichaAprendizController::class, 'store'])->name('fichas.aprendices.store');
    Route::get('/fichas/{ficha}/instructores', [FichaInstructorController::class, 'index'])->name('fichas.instructores.index');
    Route::post('/fichas/{ficha}/instructores', [FichaInstructorController::class, 'store'])->name('fichas.instructores.store');
    Route::patch('/fichas/{ficha}/instructores/{instructor}/desactivar', [FichaInstructorController::class, 'deactivate'])->name('fichas.instructores.deactivate');
    Route::patch('/fichas/{ficha}/instructores/{instructor}/toggle', [FichaInstructorController::class, 'toggle'])->name('fichas.instructores.toggle');
    Route::get('/fichas/{ficha}/asistencia', [AsistenciaController::class, 'index'])->name('fichas.asistencia.index');
    Route::post('/fichas/{ficha}/asistencia/escanear', [AsistenciaController::class, 'scan'])->name('fichas.asistencia.scan');
    Route::post('/fichas/{ficha}/asistencia/sincronizar', [AsistenciaController::class, 'sync'])->name('fichas.asistencia.sync');
    Route::get('/fichas/{ficha}/justificaciones', [JustificacionReviewController::class, 'index'])->name('fichas.justificaciones.index');
    Route::patch('/justificaciones/{justificacion}/valorar', [JustificacionReviewController::class, 'valorar'])->name('justificaciones.valorar');
    Route::get('/justificaciones/{justificacion}/archivo/{tipo}', [JustificacionReviewController::class, 'archivo'])->name('justificaciones.archivo');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::get('/aprendices/importar', [AprendizImportController::class, 'create'])->name('aprendices.import');
    Route::post('/aprendices/importar', [AprendizImportController::class, 'store'])->name('aprendices.import.store');
});
