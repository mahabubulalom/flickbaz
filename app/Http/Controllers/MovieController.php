<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    function add_movie(){
        return view('backend.add_movie');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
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



        // Insert into DB
        Movie::create([
            'title' => $request->title,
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
