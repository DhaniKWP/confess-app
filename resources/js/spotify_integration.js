document.addEventListener('DOMContentLoaded', function() {
    const songSearchInput = document.getElementById('song_search');
    const searchResultsDiv = document.getElementById('search_results');
    const spotifyTrackIdInput = document.getElementById('spotify_track_id');
    const selectedSongInfo = document.getElementById('selected_song_info');
    const selectedTrackPreviewDiv = document.getElementById('selected_track_preview');
    const previewAlbumCover = document.getElementById('preview_album_cover');
    const previewTrackName = document.getElementById('preview_track_name');
    const previewArtistName = document.getElementById('preview_artist_name');
    const previewEmbedPlayer = document.getElementById('preview_embed_player');

    // IMPORTANT: Replace with your actual Spotify Client ID and Client Secret
    // These are exposed on the frontend, which is generally not recommended for production.
    const CLIENT_ID = import.meta.env.VITE_SPOTIFY_CLIENT_ID;
    const CLIENT_SECRET = import.meta.env.VITE_SPOTIFY_CLIENT_SECRET;

    let accessToken = '';
    let searchTimeout;

    async function getAccessToken() {
        if (accessToken) {
            return accessToken;
        }

        const response = await fetch('https://accounts.spotify.com/api/token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Authorization': 'Basic ' + btoa(CLIENT_ID + ':' + CLIENT_SECRET)
            },
            body: 'grant_type=client_credentials'
        });

        const data = await response.json();
        if (data.access_token) {
            accessToken = data.access_token;
            return accessToken;
        } else {
            throw new Error('Could not retrieve Spotify access token.');
        }
    }

    async function searchSpotify(query) {
        try {
            const token = await getAccessToken();
            const response = await fetch(`https://api.spotify.com/v1/search?q=${encodeURIComponent(query)}&type=track&limit=10`, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });

            const data = await response.json();
            return data.tracks.items;
        } catch (error) {
            console.error('Error searching Spotify:', error);
            throw error;
        }
    }

    function displaySelectedTrack(track) {
        spotifyTrackIdInput.value = track.id;
        selectedSongInfo.textContent = `Selected: ${track.name} by ${track.artists.map(artist => artist.name).join(', ')}`;
        
        previewAlbumCover.src = track.album.images.length > 0 ? track.album.images[0].url : '';
        previewTrackName.textContent = track.name;
        previewArtistName.textContent = track.artists.map(artist => artist.name).join(', ');
        previewEmbedPlayer.innerHTML = `<iframe src="https://open.spotify.com/embed/track/${track.id}" width="100%" height="80" frameborder="0" allowtransparency="true" allow="encrypted-media"></iframe>`;
        selectedTrackPreviewDiv.classList.remove('hidden');
    }

    songSearchInput.addEventListener('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(async () => {
            const query = songSearchInput.value.trim();
            if (query.length > 2) {
                try {
                    const tracks = await searchSpotify(query);
                    searchResultsDiv.innerHTML = '';
                    if (tracks.length > 0) {
                        tracks.forEach(track => {
                            const trackDiv = document.createElement('div');
                            trackDiv.classList.add('p-3', 'border-b', 'border-gray-200', 'dark:border-gray-600', 'cursor-pointer', 'hover:bg-blue-50', 'dark:hover:bg-gray-600', 'transition-colors', 'duration-200', 'last:border-b-0');
                            trackDiv.innerHTML = `
                                <div class="flex items-center">
                                    ${track.album.images.length > 0 ? `<img src="${track.album.images[0].url}" class="w-12 h-12 rounded-md shadow-sm mr-3">` : ''}
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">${track.name}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">${track.artists.map(artist => artist.name).join(', ')}</p>
                                    </div>
                                </div>
                            `;
                            trackDiv.addEventListener('click', () => {
                                displaySelectedTrack(track);
                                searchResultsDiv.innerHTML = ''; // Clear results after selection
                                songSearchInput.value = track.name; // Set input to selected song name
                            });
                            searchResultsDiv.appendChild(trackDiv);
                        });
                    } else {
                        searchResultsDiv.innerHTML = '<p class="p-3 text-gray-500 dark:text-gray-400">No results found.</p>';
                    }
                } catch (error) {
                    searchResultsDiv.innerHTML = '<p class="p-3 text-red-500 dark:text-red-400">Error searching. Please check console for details.</p>';
                }
            }
        }, 500); // Debounce search by 500ms
    });

    // Clear selected song if search input is cleared
    songSearchInput.addEventListener('input', function() {
        if (songSearchInput.value.trim() === '') {
            spotifyTrackIdInput.value = '';
            selectedSongInfo.textContent = '';
            selectedTrackPreviewDiv.classList.add('hidden');
        }
    });
});