<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\Return_;

class HomeController extends Controller
{
    function home(){
        $movies = Movie::latest()->get();
        return view('frontend.home.home',[
            'movies'=> $movies,

        ]);
    }

    function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
