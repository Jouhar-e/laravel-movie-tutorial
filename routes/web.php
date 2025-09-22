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

        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::get('/{id}', [MovieController::class, 'show'])->name('show');
        Route::post('/', [MovieController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MovieController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/{id}', [MovieController::class, 'destroy'])->name('destroy');
    }
);

Route::get('/', function () {
    $movies = [
        [
            'title' => 'The Shawshank Redemption',
            'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
            'release_date' => '1994-09-23',
            'cast' => ['Tim Robbins', 'Morgan Freeman', 'Bob Gunton'],
            'genre' => ['Drama'],
            'image' => ''
        ],
        [
            'title' => 'The Godfather',
            'description' => 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.',
            'release_date' => '1972-03-24',
            'cast' => ['Marlon Brando', 'Al Pacino', 'James Caan'],
            'genre' => ['Crime', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BM2MyNjYxNmUtYTAwNi00MTYxLWJmNWYtYzZlODY3ZTk3OTFlXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Dark Knight',
            'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
            'release_date' => '2008-07-18',
            'cast' => ['Christian Bale', 'Heath Ledger', 'Aaron Eckhart'],
            'genre' => ['Action', 'Crime', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Inception',
            'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
            'release_date' => '2010-07-16',
            'cast' => ['Leonardo DiCaprio', 'Joseph Gordon-Levitt', 'Ellen Page', 'Tom Hardy', 'Ken Watanabe'],
            'genre' => ['Action', 'Adventure', 'Sci-Fi', 'Thriller'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Fight Club',
            'description' => 'An insomniac office worker and a devil-may-care soapmaker form an underground fight club that evolves into something much, much more.',
            'release_date' => '1999-10-15',
            'cast' => ['Brad Pitt', 'Edward Norton', 'Helena Bonham Carter'],
            'genre' => ['Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMmEzNTkxYjQtZTc0MC00YTVjLTg5ZTEtZWMwOWVlYzY0NWIwXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Inception',
            'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
            'release_date' => '2010-07-16',
            'cast' => ['Leonardo DiCaprio', 'Joseph Gordon-Levitt', 'Ellen Page'],
            'genre' => ['Action', 'Adventure', 'Sci-Fi'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Matrix',
            'description' => 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.',
            'release_date' => '1999-03-31',
            'cast' => ['Keanu Reeves', 'Laurence Fishburne', 'Carrie-Anne Moss'],
            'genre' => ['Action', 'Sci-Fi'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BNzQzOTk3OTAtNDQ0Zi00ZTVkLWI0MTEtMDllZjNkYzNjNTc4L2ltYWdlXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Goodfellas',
            'description' => 'The story of Henry Hill and his life in the mob, covering his relationship with his wife Karen Hill and his mob partners Jimmy Conway and Tommy DeVito.',
            'release_date' => '1990-09-21',
            'cast' => ['Robert De Niro', 'Ray Liotta', 'Joe Pesci'],
            'genre' => ['Biography', 'Crime', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BY2NkZjEzMDgtN2RjYy00YzM1LWI4ZmQtMjIwYjFjNmI3ZGEwXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Lord of the Rings: The Fellowship of the Ring',
            'description' => 'A meek Hobbit from the Shire and eight companions set out on a journey to destroy the powerful One Ring and save Middle-earth from the Dark Lord Sauron.',
            'release_date' => '2001-12-19',
            'cast' => ['Elijah Wood', 'Ian McKellen', 'Orlando Bloom'],
            'genre' => ['Adventure', 'Drama', 'Fantasy'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BN2EyZjM3NzUtNWUzMi00MTgxLWI0NTctMzY4M2VlOTdjZWRiXkEyXkFqcGdeQXVyNDUzOTQ5MjY@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Forrest Gump',
            'description' => 'The presidencies of Kennedy and Johnson, the events of Vietnam, Watergate, and other historical events unfold through the perspective of an Alabama man with an IQ of 75.',
            'release_date' => '1994-07-06',
            'cast' => ['Tom Hanks', 'Robin Wright', 'Gary Sinise'],
            'genre' => ['Drama', 'Romance'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BNWIwODRlZTUtY2U3ZS00Yzg1LWJhNzYtMmZiYmEyNmU1NjMzXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Avengers',
            'description' => 'Earth\'s mightiest heroes must come together and learn to fight as a team to stop the mischievous Loki and his alien army from enslaving humanity.',
            'release_date' => '2012-05-04',
            'cast' => ['Robert Downey Jr.', 'Chris Evans', 'Scarlett Johansson'],
            'genre' => ['Action', 'Adventure', 'Sci-Fi'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BNDYxNjQyMjAtNTdiOS00NGYwLWFmNTAtNThmYjU5ZGI2YTI1XkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Interstellar',
            'description' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
            'release_date' => '2014-11-07',
            'cast' => ['Matthew McConaughey', 'Anne Hathaway', 'Jessica Chastain'],
            'genre' => ['Adventure', 'Drama', 'Sci-Fi'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BZjdkOTU3MDktN2IxOS00OGEyLWFmMjktY2FiMmZkNWIyODZiXkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Parasite',
            'description' => 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.',
            'release_date' => '2019-05-30',
            'cast' => ['Song Kang-ho', 'Lee Sun-kyun', 'Cho Yeo-jeong'],
            'genre' => ['Comedy', 'Drama', 'Thriller'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BYWZjMjk3ZTItODQ2ZC00NTY5LWE0ZDYtZTI3MjcwN2Q5NTVkXkEyXkFqcGdeQXVyODk4OTc3MTY@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Silence of the Lambs',
            'description' => 'A young F.B.I. cadet must receive the help of an incarcerated and manipulative cannibal killer to help catch another serial killer.',
            'release_date' => '1991-02-14',
            'cast' => ['Jodie Foster', 'Anthony Hopkins', 'Lawrence A. Bonney'],
            'genre' => ['Crime', 'Drama', 'Thriller'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BNjNhZTk0ZmEtNjJhMi00YzFlLWE1MmEtYzM1M2ZmMGMwMTU4XkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Gladiator',
            'description' => 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.',
            'release_date' => '2000-05-05',
            'cast' => ['Russell Crowe', 'Joaquin Phoenix', 'Connie Nielsen'],
            'genre' => ['Action', 'Adventure', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMDliMmNhNDEtODUyOS00MjNlLTgxODEtN2U3NzIxMGVkZTA1L2ltYWdlXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Lion King',
            'description' => 'Lion prince Simba and his father are targeted by his bitter uncle, who wants to ascend the throne himself.',
            'release_date' => '1994-06-24',
            'cast' => ['Matthew Broderick', 'Jeremy Irons', 'James Earl Jones'],
            'genre' => ['Animation', 'Adventure', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BYTYxNGMyZTYtMjE3MS00MzNjLWFjNmYtMDk3N2FmM2JiM2M1XkEyXkFqcGdeQXVyNjY5NDU4NzI@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Departed',
            'description' => 'An undercover cop and a mole in the police attempt to identify each other while infiltrating an Irish gang in South Boston.',
            'release_date' => '2006-10-06',
            'cast' => ['Leonardo DiCaprio', 'Matt Damon', 'Jack Nicholson'],
            'genre' => ['Crime', 'Drama', 'Thriller'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BMTI1MTY2OTIxNV5BMl5BanBnXkFtZTYwNjQ4NjY3._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Whiplash',
            'description' => 'A promising young drummer enrolls at a cut-throat music conservatory where his dreams of greatness are mentored by an instructor who will stop at nothing to realize a student\'s potential.',
            'release_date' => '2014-10-15',
            'cast' => ['Miles Teller', 'J.K. Simmons', 'Paul Reiser'],
            'genre' => ['Drama', 'Music'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BOTA5NDZlZGUtMjAxOS00YTRkLTkwYmMtYWQ0NWEwZDZiNjEzXkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'Joker',
            'description' => 'In Gotham City, mentally troubled comedian Arthur Fleck is disregarded and mistreated by society. He then embarks on a downward spiral of revolution and bloody crime.',
            'release_date' => '2019-10-04',
            'cast' => ['Joaquin Phoenix', 'Robert De Niro', 'Zazie Beetz'],
            'genre' => ['Crime', 'Drama', 'Thriller'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BNGVjNWI4ZGUtNzE0MS00YTJmLWE0ZDctN2ZiYTk2YmI3NTYyXkEyXkFqcGdeQXVyMTkxNjUyNQ@@._V1_FMjpg_UX1000_.jpg'
        ],
        [
            'title' => 'The Social Network',
            'description' => 'As Harvard student Mark Zuckerberg creates the social networking site that would become Facebook, he is sued by the twins who claimed he stole their idea.',
            'release_date' => '2010-10-01',
            'cast' => ['Jesse Eisenberg', 'Andrew Garfield', 'Justin Timberlake'],
            'genre' => ['Biography', 'Drama'],
            'image' => 'https://m.media-amazon.com/images/M/MV5BOGUyZDUxZjEtMmIzMC00MzlmLTg4MGItZWJmMzBhZjE0Mjc1XkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_FMjpg_UX1000_.jpg'
        ]
    ];
    return view('welcome', ['movies' => $movies]);
});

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

Route::get('/home', function () {
    // $name = '<h1>laravel</h1>';
    // $user = [
    //     'name' => 'Jauhari',
    //     'email' => 'jauhari@gmail.com',
    //     'role' => 'user',
    // ];

    // $moviesCategories = 'action';

    $movies = [
        ['title' => 'Movie 1', 'category' => 'action'],
        ['title' => 'Movie 2', 'category' => 'drama'],
        ['title' => 'Movie 3', 'category' => 'horror'],
        ['title' => 'Movie 4', 'category' => 'action'],
        ['title' => 'Movie 5', 'category' => 'drama'],
        ['title' => 'Movie 6', 'category' => 'horror'],
    ];

    return view('home');
});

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

Route::get('/session', function (Request $request) {
    // session(['is_membership' => 'yes']);
    // session(['days' => ['Monday', 'Tuesday', 'Wednesday']]);
    // session()->push('days', 'Thursday');
    // session()->put('days', array_diff(session('days', []), ['Thursday']));
    session()->forget('days');
    return $request->session()->all();
});
