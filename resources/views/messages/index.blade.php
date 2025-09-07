@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8"> {{-- Increased max-width --}}
        <div class="flex justify-between items-center mb-10 sticky top-20 z-40 bg-gray-100 dark:bg-gray-900 py-4 rounded-lg shadow-md"> {{-- Increased margin-bottom --}}
            <h1 class="text-4xl font-extrabold text-gray-800 dark:text-gray-200">Message Feed</h1>
        </div>

        <div class="mb-10 sticky top-36 z-30 bg-gray-100 dark:bg-gray-900 py-4 rounded-lg shadow-md"> {{-- Increased margin-bottom --}}
            <form action="{{ route('messages.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="text" name="search" placeholder="Search by recipient name..." class="flex-grow border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200" value="{{ request('search') }}">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white p-3 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('messages.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 p-3 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-10"> {{-- Adjusted grid: default 1, md 2, lg 2 --}}
            @forelse ($messages as $message)
                <div class="bg-white dark:bg-gray-800 p-10 rounded-2xl shadow-xl hover:shadow-2xl transition-shadow duration-300 border border-gray-200 dark:border-gray-700 mb-10"> {{-- Increased padding, stronger shadow, increased margin-bottom --}}
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">To: {{ $message->to_name }}</h2> {{-- Larger font for recipient --}}
                    <p class="text-xl leading-relaxed text-gray-700 dark:text-gray-300 mb-6">{{ $message->message_body }}</p> {{-- Larger font for message body, increased margin-bottom --}}

                    @if($message->spotify_track_id)
                        <div class="mt-6 rounded-lg overflow-hidden"> {{-- Increased margin-top --}}
                            <iframe src="https://open.spotify.com/embed/track/{{ $message->spotify_track_id }}"
                                width="100%" height="120" frameborder="0" allowtransparency="true" allow="encrypted-media"> {{-- Increased height --}}
                            </iframe>
                        </div>
                    @endif

                    <p class="text-gray-500 dark:text-gray-500 text-xs mt-6 text-right">{{ $message->created_at->diffForHumans() }}</p> {{-- Increased margin-top --}}
                </div>
            @empty
                <p class="text-gray-600 dark:text-gray-400 text-center col-span-full">No messages found.</p>
            @endforelse
        </div>
    </div>
@endsection