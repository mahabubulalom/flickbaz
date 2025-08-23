@extends('dashboard')
@section('content')


    <div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md mt-4">
        <h2 class="text-2xl font-semibold mb-4">Add Movie</h2>
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('movie.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Title -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Title</label>
                <input type="text" name="title" placeholder="Movie Title" required class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- details -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Details</label>
                <textarea  id="" cols="30" rows="10" name="details" placeholder="Movie Details Heare" required class="w-full border rounded px-4 py-2 focus:outline-none focus:ring"></textarea>
                    @error('details')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- image -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Image</label>
                <input type="file" name="image" required class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- link -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">link</label>
                <input type="url" name="movie_link" placeholder="https://example.com" required class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">Add Movie</button>
        </form>
    </div>

@endsection
