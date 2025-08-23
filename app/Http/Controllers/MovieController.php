<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    function movie_show($slug){
        $movie = Movie::where('slug', $slug)->get();
        $movie_id = $movie->first()->id;
        $movie_info = movie::find($movie_id);

        $latest_movie = Movie::where('id', '!=', $movie_info->id)->latest()->get();


        return view('frontend.home.show',[
            'movie_info' => $movie_info,
            'latest_movie' => $latest_movie,
        ]);
    }

    function add_movie(){
        return view('backend.add_movie');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'details' => 'required',
            'image' => 'required|image',
            'movie_link' => 'required|url',
        ]);

        // Image Upload
        // $image = $request->file('image');
        // $imageName = time().'.'.$image->getClientOriginalExtension();
        // $location = public_path('uploads/movies/'.$imageName);

        // Image::make($image)->resize(400, 250)->save($location);



        $image = $request->image;
        $manager = new ImageManager(new Driver());
        $extension = $image->extension();
        $img = $manager->read($image);
        $file_name = Str::slug($request->title) . '-' . time() . '.' . $extension;



        $img->save(public_path('uploads/thambnail/' . $file_name));
        $slug = Str::slug($request->title) . '-' . random_int(10000000, 999999999);


        // Insert into DB
        Movie::create([
            'title' => $request->title,
            'details' => $request->details,
            'slug' => $slug,
            'image' => $file_name,
            'movie_link' => $request->movie_link,
            // নিচেরগুলো ডিফল্টভাবে 0 হয়ে যাবে
        ]);

        return back()->with('success', 'Movie added successfully!');
    }


    public function countView(Request $request)
    {
        $movie = Movie::find($request->movie_id);

        if ($movie) {
            $movie->increment('views');
            return response()->json(['success' => true, 'views' => $movie->views]);
        }

        return response()->json(['success' => false], 404);
    }

    public function like(Request $request)
    {
        $movie = Movie::find($request->movie_id);

        if ($movie) {
            $movie->increment('likes');
            return response()->json(['success' => true, 'likes' => $movie->likes]);
        }

        return response()->json(['success' => false], 404);
    }
}
