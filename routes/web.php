<?php

use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

$movies = [];

Route::group(
    [
        // 'middleware' => ['isAuth'],
        'prefix' => 'movie',
        'as' => 'movie.',
    ],

    function () use ($movies) {

        Route::get('/', [MovieController::class, 'index']);

        Route::get('/{id}', [MovieController::class, 'show']);

        Route::post('/', [MovieController::class, 'store']);

        Route::put('/{id}', [MovieController::class, 'update']);

        Route::delete('/{id}', [MovieController::class, 'destroy']);
    }
);

Route::get('/', [HomeController::class, 'index']);

Route::get('/pricing', function () use ($movies) {
    return 'Pleace choose a membership plan to access premium content.';
});

Route::get('/login', function () {
    return 'Login Page';
})->name('login');

Route::post('request', function (Request $request) {
    // dd($request);
    // $input = $request->input();
    // $input = $request->input('colors.*');
    // $input = $request->query();
    // return $input;

    // $data = $request->date('schedule', 'Y-m-d', 'Asia/Jakarta')->addYear(2);
    // return $data->diffForHumans();


    // if ($request->has(['email','password'])) {
    //     // return $request->input('name');
    //     return 'Login Success';
    // }

    // if ($request->hasAny(['email', 'password'])) {
    //     // return $request->input('name');
    //     return 'Login Success';
    // }

    $request->merge(['email' => 'ada@.com']);

    if ($request->missing(['email'])) {
        return 'Login Failed, please check your email and password';
    } else {
        return 'Login Success';
    }

    return false;
});

Route::get('/response', function () {
    return response('Oke', 201);
});

Route::get('/cahce-control', function () {
    return Response::make('Page allows caching', 200)->header('Cache-Control', 'max-age=3600, public');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/logout', function () {
    // return redirect()->action([HomeController::class, 'index']);
    return view('home');
});

Route::get('/logout', function () {
    return redirect('/');
});

// Route::get('/logout', function () {
//     return redirect()->route('home', ['sourceUrl' => 'Logout']);
// });

Route::get('/web-luar', function () {
    // return redirect()->away('https://www.laravel.com');
    return redirect('https://www.laravel.com');
});
