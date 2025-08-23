@extends('layouts.frontend')

@section('content')

  <!-- Top Banner Section -->
  <section class=" py-4 px-4">
    <div class="max-w-7xl mx-auto">
      <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 p-4 rounded text-center text-lg font-semibold">
        🟡 Top Advertisement Banner (728x90)
      </div>
    </div>
  </section>




  <!-- Hero Banner Section -->
  <section class="bg-gray-800 text-white py-16 px-6">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
      <!-- Left Text -->
      <div>
        <h3 class="text-yellow-400 text-xl font-semibold mb-2">WELCOME!</h3>
        <h1 class="text-4xl font-bold mb-4">The Best Movie Experience</h1>
        <p class="text-gray-300 mb-6">Explore the world of romance with thousands of classic and new love stories in high-quality streaming.</p>
        <a href="https://www.profitableratecpm.com/k5rpsnj1x?key=ae06657156487975470ad07177d9b7a7" class="bg-yellow-500 text-gray-900 font-semibold px-5 py-2 rounded hover:bg-yellow-400">
          Browse Movies
        </a>
      </div>

      <!-- Right Image -->
      <div class="h-64 overflow-hidden">
        <!-- Right Image Grid -->
        <div class="grid grid-cols-2 gap-4">
        <div class="w-[300px] h-[250px] bg-yellow-300 rounded overflow-hidden">
            <img src="" alt="Movie 1" class="w-full h-full object-cover">
        </div>
        <div class="w-[300px] h-[250px] bg-yellow-300 rounded overflow-hidden">
            <img src="{{ asset('uploads') }}/thambnail/got-boobs-air-blow-n-bang-with-ivy-rose-and-mike-mancini-1754555811.jpg" alt="Movie 2" class="w-full h-full object-cover">
        </div>
        </div>

      </div>
    </div>
  </section>



  <!-- Movie Section -->
<section class="bg-gray-700 py-10">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-white mb-6">Latest Movies</h2>

    <!-- Slider -->
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">

        <!-- Movie Card -->
        @foreach($latest_movies->take(10) as $latest_movies)
            <div class="swiper-slide">
                <a href="{{ url('/movie/show', $latest_movies->slug) }}">
                <div class="relative h-[450px] w-[300px] overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('uploads/thambnail') }}/{{ $latest_movies->image }}" alt="Movie Poster" class="h-full w-full object-cover">
                    <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-70 text-white text-lg font-semibold p-3">
                    {{ Str::limit(strip_tags($latest_movies->title), 25) }}
                    </div>
                </div>
                </a>
            </div>
        @endforeach

      </div>

      <!-- Slider Controls -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>




  <!-- Latest Movies & Sidebar Ad -->
  <section class="py-10 px-6">
    <div class="max-w-7xl mx-auto">
      <h2 class="text-2xl font-semibold mb-6 text-center">🎬 Latest Movies</h2>
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Movie Grid -->
        <div class="lg:col-span-3 grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

        {{-- <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-6 py-8"> --}}


            <!-- Movie Card (repeat as needed) -->

            {{-- <div class="bg-white shadow rounded overflow-hidden">
                <img src="https://source.unsplash.com/400x250/?action" alt="Movie" class="w-full h-48 object-cover">

                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Action Hero</h3>

                    <!-- Icon Row -->
                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                        <span class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>321</span>
                        </span>
                        <span>👍 120</span>
                        <span>👎 5</span>
                        <span>💬 12</span>
                    </div>
                </div>
            </div> --}}



            @foreach($movies as $movie)
            <a href="{{ $movie->movie_link }}">
                <div class="bg-white shadow rounded overflow-hidden movie-card" data-id="{{ $movie->id }}">
                    <img src="{{ asset('uploads/thambnail') }}/{{ $movie->image }}" alt="Movie" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-bold mb-2"> {{ Str::limit(strip_tags($movie->title), 25) }}</h3>
                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <span class="view-count">{{ $movie->views }}</span>
                            </span>
                            <span class="like-count">👍 {{ $movie->likes }}</span>
                            <span>👎 {{ $movie->dislikes }}</span>
                            <span>💬 {{ $movie->comments }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach



            {{-- view ajax --}}
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    let seenMovies = new Set();

                    document.querySelectorAll('.movie-card').forEach(function (card) {
                        let movieId = card.getAttribute('data-id');

                        // শুধু একবার hit করার জন্য check
                        if (!seenMovies.has(movieId)) {
                            seenMovies.add(movieId);

                            fetch("{{ route('movie.countView') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({ movie_id: movieId })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // নতুন view সংখ্যা দেখাও (চাইলে)
                                    card.querySelector('.view-count').innerText = data.views;
                                }
                            });
                        }
                    });
                });
            </script>

            {{-- like ajax --}}

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    document.querySelectorAll('.movie-card').forEach(function (card) {
                        let movieId = card.getAttribute('data-id');

                        // Card click করলে like increment
                        card.addEventListener('click', function () {
                            fetch("{{ route('movie.like') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({ movie_id: movieId })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    card.querySelector('.like-count').innerText = data.likes;
                                }
                            });
                        });
                    });
                });
            </script>






          <!-- Repeat similar movie cards or loop in Blade/Laravel -->

        </div>

        <!-- Responsive Sidebar Ad -->
        <div class=" w-full">
            <div class="mb-4">
                <div class="bg-yellow-50 border mb-4 border-yellow-200 text-yellow-800  rounded flex items-center justify-center text-center font-semibold text-lg ">
                    📢 Side Ad Slot <br> (300x250 or 300x600)
                </div>
                <div class="bg-yellow-50 border mb-4 border-yellow-200 text-yellow-800  rounded flex items-center justify-center text-center font-semibold text-lg ">
                    📢 Side Ad Slot <br> (300x250 or 300x600)
                </div>
                <div class="bg-yellow-50 border mb-4 border-yellow-200 text-yellow-800  rounded flex items-center justify-center text-center font-semibold text-lg ">
                    📢 Side Ad Slot <br> (300x250 or 300x600)
                </div>

            </div>
        </div>
      </div>
    </div>
  </section>



    <!-- Top Banner Section -->
    <section class=" py-4 px-4">
        <div class="max-w-7xl mx-auto">
        <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 p-4 rounded text-center text-lg font-semibold">
            🟡 Top Advertisement Banner (728x90)
        </div>
        </div>
    </section>



    @endsection
