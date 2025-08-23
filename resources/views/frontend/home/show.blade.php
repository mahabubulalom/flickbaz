@extends('layouts.frontend')

@section('content')


<section class=" bg-white">
    <div class="max-w-3xl mx-auto px-4 py-10">
        <!-- date -->
        <p class="text-sm text-gray-500 mb-2">{{ $movie_info->updated_at==NULL?$movie_info->created_at->diffForHumans():$movie_info->updated_at->diffForHumans() }}</p>

        <!-- title -->
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        {{ $movie_info->title }}
        </h1>

        <!-- image -->
        <div class="mb-6">
            <a href="{{ $movie_info->movie_link }}" class="relative block">
                <!-- ইমেজ -->
                <img src="{{ asset('uploads/thambnail') }}/{{ $movie_info->image }}"
                    alt="Blog Image"
                    class="w-full rounded-xl shadow-md object-cover">

                <!-- Play Icon Overlay -->
                <span class="absolute inset-0 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="white"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        class="w-32 h-32 bg-black bg-opacity-50 rounded-full p-4 shadow-lg hover:bg-opacity-70 transition">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-5.197-3.027A1 1 0 008 9.027v5.946a1 1 0 001.555.832l5.197-3.027a1 1 0 000-1.664z" />
                    </svg>
                </span>
            </a>

        </div>

        <!-- details -->
        <div class="prose max-w-none text-lg leading-relaxed text-gray-700">
            <p>
            {{ $movie_info->details }}
            </p>
        </div>
    </div>
  </section>


  @endsection
