<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SonController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QuiSommesNousController;
use App\Http\Controllers\FavoriController;
use App\Http\Controllers\AmbianceController;

//Accès à la racine de l'application
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sons', [SonController::class, 'index'])->name('sons.index');
Route::get('/wavesurfer', function() {return view('wavesurfer');});
Route::get('/mentions-legales', function() {return view('mentions');})->name('mentions-legales');;
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/test', function() {return view('test');})->name('test');
Route::get('/qui-sommes-nous', [QuiSommesNousController::class, 'index'])->name('qui-sommes-nous');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/favoris', [FavoriController::class, 'index'])->name('favoris.index');
    Route::post('/favoris/{son}/toggle', [FavoriController::class, 'toggle'])->name('favoris.toggle');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/ambiances', [AmbianceController::class, 'index'])->name('ambiances.index');
    Route::get('/ambiances/ajout', [AmbianceController::class, 'ajouter'])->name('ambiances.ajouter');
    Route::post('/ambiances', [AmbianceController::class, 'enregistrer'])->name('ambiances.enregistrer');
    Route::get('/ambiances/modif', [AmbianceController::class, 'modifier'])->name('ambiances.modifier');
    Route::get('/ambiances/', [AmbianceController::class, 'mettreAJour'])->name('ambiances.mettreAJour');
    Route::get('/ambiances/suppr', [AmbianceController::class, 'supprimer'])->name('ambiances.supprimer');
    Route::delete('/ambiances/', [AmbianceController::class, 'effacer'])->name('ambiances.effacer');
});

require __DIR__.'/auth.php';
