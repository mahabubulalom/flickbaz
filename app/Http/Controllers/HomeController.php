<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\Return_;

class HomeController extends Controller
{
    function home(){
        $latest_movies = Movie::latest()->get();
        $movies = Movie::latest()->skip(10)->take(9)->get();
        return view('frontend.home.home',[
            'latest_movies'=> $latest_movies,
            'movies'=> $movies,

        ]);
    }

    function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
