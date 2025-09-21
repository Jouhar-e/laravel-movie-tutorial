<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class MovieController extends Controller
{
    public $movies;

    public function __construct()
    {
        $this->movies = [];

        for ($i = 0; $i < 10; $i++) {
            $this->movies[] = [
                'title' => 'Movie ' . $i,
                'description' => 'Description for Movie ',
                'release_year' => 2000,
            ];
        }
    }

    public static function middleware()
    {
        return [
            // 'isAuth',
            // new Middleware('isMember', only: ['show']),
            // new Middleware('isMember', except: ['show']) // pengeculian
        ];
    }

    public function index()
    {
        $movies = $this->movies;
        // return view('movies.index', ['movies' => $movies]);
        // return view('movies.index', compact('movies'));
        // return view('movies.index')->with('movies', $movies);
        return view('movies.index', compact('movies'))->with('pageTitle', 'Daftar Movie');
    }

    public function show($id)
    {
        $movies = $this->movies[$id];
        return view('movies.show', ['movie' => $movies]);
    }

    public function store()
    {

        $this->movies[] = [
            'title' => request('title'),
            'description' => request('description'),
            'release_year' => request('release_year'),
        ];

        return $this->movies;
    }

    public function update(Request $request, $id)
    {
        // $this->movies[$id] = [
        //     'title' => request('title'),
        //     'description' => request('description'),
        //     'release_year' => request('release_year'),
        // ];

        // return $this->movies;

        return $request->all();
    }

    public function destroy($id)
    {
        unset($this->movies[$id]);
        return $this->movies;
    }
}
