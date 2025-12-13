    <?php

    use App\Http\Controllers\Controller;
    use App\Http\Controllers\Home;
    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\OrderController;
    use Illuminate\Support\Facades\Route;


    Route::get('order', [OrderController::class, 'index']);
    // route to store order from frontend
    Route::post('order', [OrderController::class, 'store']);
    // print route for invoice after order created
    Route::get('order/{order}/print', [OrderController::class, 'print'])->name('order.print');
