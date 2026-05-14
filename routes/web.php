<?php

use App\Http\Controllers\FruitController;
use App\Http\Controllers\ProfileController;
use App\Models\Fruit;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login'); 
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    

    // barryvdh export to pdf route huhu (need: composer require barryvdh/laravel-dompdf and a pdf blade)
    Route::get('/fruits/pdf', [FruitController::class, 'export2PDF'])->name('fruits.pdf');

    // export to cvs
    Route::get('/fruits_exp', function () {
        $fruits = Fruit::all();
        $filename = "fruits.cvs";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];
        $callback = function () use ($fruits) {
            $file = fopen('php://output', 'w');
            // Header row
            fputcsv($file, ['ID', 'Name', 'Age', 'Course']);
            // Data rows
            foreach ($fruits as $fruit) {
                fputcsv($file, [
                    $fruit->id,
                    $fruit->fruit_name,
                    $fruit->category,
                    $fruit->price,
                    $fruit->stock,
                    $fruit->availability,
                    $fruit->description
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    });

    // FRUITS ROUTE
    Route::resource('/fruits', FruitController::class);

});

require __DIR__ . '/auth.php';
