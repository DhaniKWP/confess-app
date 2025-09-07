@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-gray-800 dark:text-gray-200 mb-8 text-center">Create New Message</h1>

        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Left Column: Message Form --}}
                <div>
                    <form action="{{ route('messages.store') }}" method="POST">
                        @csrf

                        <div class="mb-6">
                            <label for="to_name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">To:</label>
                            <input type="text" name="to_name" id="to_name" class="shadow-sm appearance-none border border-gray-300 dark:border-gray-600 rounded-lg w-full py-3 px-4 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 transition-all duration-200" required>
                            @error('to_name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="message_body" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Message:</label>
                            <textarea name="message_body" id="message_body" rows="7" class="shadow-sm appearance-none border border-gray-300 dark:border-gray-600 rounded-lg w-full py-3 px-4 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 transition-all duration-200" required></textarea>
                            @error('message_body')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="song_search" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Search Song (optional):</label>
                            <input type="text" id="song_search" class="shadow-sm appearance-none border border-gray-300 dark:border-gray-600 rounded-lg w-full py-3 px-4 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 transition-all duration-200 mb-3" placeholder="Search for a song...">
                            <input type="hidden" name="spotify_track_id" id="spotify_track_id">
                            <p id="selected_song_info" class="text-gray-600 dark:text-gray-400 text-sm mt-2 mb-4"></p>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Right Column: Spotify Search Results and Selected Track Info --}}
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Spotify Search Results</h3>
                    <div id="search_results" class="border border-gray-300 dark:border-gray-600 rounded-lg max-h-96 overflow-y-auto bg-gray-50 dark:bg-gray-700 p-2 mb-4 shadow-inner"></div>
                    
                    <div id="selected_track_preview" class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 hidden">
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Selected Track Preview</h3>
                        <div class="flex items-center mb-4">
                            <img id="preview_album_cover" src="" alt="Album Cover" class="w-24 h-24 rounded-lg shadow-md mr-4">
                            <div>
                                <p id="preview_track_name" class="font-bold text-lg text-gray-800 dark:text-gray-200"></p>
                                <p id="preview_artist_name" class="text-gray-600 dark:text-gray-400 text-sm"></p>
                            </div>
                        </div>
                        <div id="preview_embed_player"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @vite('resources/js/spotify_integration.js')
@endsection