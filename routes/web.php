<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\livresController;
use App\Http\Controllers\categoriesController;
use App\Http\Controllers\empruntsController;
use App\Http\Controllers\catalogueController;
use App\Http\Controllers\historiqueController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    $livres = App\Models\livres::all();
    return view('welcome', compact('livres'));
})->name('welcome');
Route::get('/livres/categorie/{id}', [LivreController::class, 'rechercherParCategorie'])
    ->name('livres.categorie');

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::middleware(['auth', 'role:admin'])->prefix('/admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin-dashboard',[
            'totalLivres' => App\Models\livres::count(),
            'totalMembres' => App\Models\User::where('role', 'member')->count(),
            'totalEmprunts' => App\Models\emprunts::count(),
            'totalCategories' => App\Models\categories::count(),
        ]);
    })->name('admin.dashboard');

});
Route::middleware(['auth', 'role:member'])->prefix('/member')->group(function () {
    Route::get('/dashboard', function () {
        $emprunts = App\Models\emprunts::where('user_id', auth()->id())
        ->with('livres')
        ->latest()
        ->take(5)
        ->get();
        return view('membre-dashboard',[
        'emprunts'      => $emprunts,
        'totalEmprunts' => App\Models\emprunts::where('user_id', auth()->id())->count(),
        'enCours'       => App\Models\emprunts::where('user_id', auth()->id())->where('status', 'emprunté')->count(),
        'retournes'     => App\Models\emprunts::where('user_id', auth()->id())->where('status', 'retourné')->count(),
        ]);
    })->name('member.dashboard');   
});
route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/livres', [livresController::class, 'index'])->name('livres.index');
    Route::get('/livres/create', [livresController::class, 'create'])->name('livre.create');
    Route::post('/livres', [livresController::class, 'store'])->name('livre.store');
    Route::get('/livres/{id}/edit', [livresController::class, 'edit'])->name('livres.edit');
    Route::put('/livres/{id}', [livresController::class, 'update'])->name('livres.update');
    Route::delete('/livres/{id}', [livresController::class, 'destroy'])->name('livres.destroy');
    Route::get('/categories', [categoriesController::class, 'index'])->name('categories.index');
    Route::post('/categories', [categoriesController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [categoriesController::class, 'destroy'])->name('categories.destroy');
    Route::get('/emprunts', [empruntsController::class, 'index'])->name('emprunts.index');
    Route::get('/user', [userController::class, 'index'])->name('user.index');
    Route::post('/user', [userController::class, 'store'])->name('user.store');
    Route::patch('/emprunts/{id}/emprunter', [empruntsController::class, 'emprunter'])->name('emprunts.emprunter');
    Route::patch('/emprunts/{id}/retourner', [empruntsController::class, 'retourner'])->name('emprunts.retourner');
});

Route::middleware(['auth','role:member'])->prefix('member')->group(function(){
    Route::get('/catalogue', [catalogueController::class, 'index'])->name('catalogue.index');
    Route::post('/catalogue', [catalogueController::class, 'store'])->name('catalogue.store');
    Route::get('/historique', [historiqueController::class, 'mesEmprunts'])->name('historique.index');
    Route::get('/mesemprunts', [empruntsController::class, 'store'])->name('mes.emprunts');
    Route::post('/emprunts', [empruntsController::class, 'store'])->name('emprunts.store');
});
Route::get('/emprunts/export-pdf', [empruntsController::class, 'exportPdf'])->name('emprunts.pdf');
Route::post('/emprunts/{id}/rappel', [empruntsController::class, 'envoyerRappel'])
    ->name('emprunts.rappel');
require __DIR__.'/auth.php';
    