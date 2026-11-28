<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>sonnenbrandi Musikwichteln 2026</title>
    <link rel="stylesheet" href="https://unpkg.com/98.css@0.1.18/dist/98.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="win98-body">

    <div class="page">
        <img src="logo.png" alt="Musikwichteln Logo" class="logo">

            <form id="musicForm">
                <div class="field-row-stretch">
                    <label for="song">Song suchen oder Link einfügen</label>
                </div>
                <div class="field-row-stretch search-container">
                    <input type="text" id="song" name="song" required autocomplete="off">
                    <div id="searchResults" class="search-results"></div>
                </div>
                <div class="field-row-stretch">
                    <small>Tippe einen Songtitel für Vorschläge, oder füge direkt einen Link ein.</small>
                </div>

                <div id="preview" class="sunken-panel" style="display: none; margin-top: 8px;"></div>

                <fieldset>
                    <legend>Persönliche Nachricht (optional)</legend>
                    <div class="field-row-stretch">
                        <textarea id="message" name="message" rows="4"></textarea>
                    </div>
                </fieldset>

                <div class="field-row-stretch">
                    <label for="email">Deine E-Mail (damit du dein Wichtel-Geschenk bekommst)</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="field-row" style="justify-content: flex-end; margin-top: 12px;">
                    <button type="submit" class="btn-primary">Abschicken</button>
                </div>
            </form>

            <div id="response" class="sunken-panel" style="display: none; margin-top: 12px; padding: 8px;"></div>
    </div>

    <script>
    const songInput = document.getElementById('song');
    const searchResults = document.getElementById('searchResults');
    const preview = document.getElementById('preview');

    let searchTimeout = null;

    function isUrl(value) {
        return /^(https?:\/\/|www\.|open\.spotify\.com|youtu\.be|youtube\.com)/i.test(value.trim());
    }

    songInput.addEventListener('input', () => {
        const value = songInput.value.trim();
        clearTimeout(searchTimeout);

        // Link-Erkennung: Spotify/YouTube-Vorschau anzeigen, keine Suche
        if (isUrl(value)) {
            searchResults.classList.remove('visible');
            searchResults.innerHTML = '';
            updateLinkPreview(value);
            return;
        }

        // Keine Suche bei leeren oder zu kurzen Eingaben
        if (value.length < 2) {
            searchResults.classList.remove('visible');
            searchResults.innerHTML = '';
            if (!value) {
                preview.innerHTML = '';
                preview.style.display = 'none';
            }
            return;
        }

        // iTunes-Suche starten
        searchResults.innerHTML = '<div class="search-loading">Suche...</div>';
        searchResults.classList.add('visible');

        searchTimeout = setTimeout(() => {
            fetch(`https://itunes.apple.com/search?term=${encodeURIComponent(value)}&media=music&limit=8`)
                .then(r => r.json())
                .then(data => renderResults(data.results))
                .catch(() => {
                    searchResults.innerHTML = '<div class="search-loading">Suche fehlgeschlagen.</div>';
                });
        }, 300);
    });

    function renderResults(results) {
        if (!results || results.length === 0) {
            searchResults.innerHTML = '<div class="search-loading">Keine Ergebnisse.</div>';
            return;
        }

        searchResults.innerHTML = results.map(track => {
            const artwork = track.artworkUrl100 || '';
            const title = escapeHtml(track.trackName || 'Unbekannt');
            const artist = escapeHtml(track.artistName || '');
            const previewUrl = track.previewUrl || '';
            return `
                <div class="search-result"
                     data-title="${title}"
                     data-artist="${artist}"
                     data-preview="${previewUrl}"
                     data-artwork="${artwork}">
                    ${artwork ? `<img src="${artwork}" alt="">` : ''}
                    <div class="search-result-info">
                        <div class="search-result-title">${title}</div>
                        <div class="search-result-artist">${artist}</div>
                    </div>
                </div>
            `;
        }).join('');

        searchResults.querySelectorAll('.search-result').forEach(el => {
            el.addEventListener('click', () => selectResult(el));
        });
    }

    function selectResult(el) {
        const title = el.dataset.title;
        const artist = el.dataset.artist;
        const previewUrl = el.dataset.preview;
        const artwork = el.dataset.artwork;

        songInput.value = artist ? `${title} — ${artist}` : title;

        if (previewUrl || artwork) {
            preview.innerHTML = `
                <div class="track-preview">
                    ${artwork ? `<img src="${artwork}" alt="" class="track-preview-artwork">` : ''}
                    <div class="track-preview-info">
                        <div class="track-preview-title">${escapeHtml(title)}</div>
                        ${artist ? `<div class="track-preview-artist">${escapeHtml(artist)}</div>` : ''}
                        ${previewUrl ? `
                            <div class="audio-player">
                                <button type="button" class="audio-play-btn" data-src="${previewUrl}">▶</button>
                                <div class="audio-progress">
                                    <div class="audio-progress-bar"></div>
                                </div>
                                <span class="audio-time">0:00</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
            preview.style.display = 'block';

            // Audio-Player initialisieren
            if (previewUrl) {
                initAudioPlayer(preview.querySelector('.audio-player'));
            }
        }

        searchResults.classList.remove('visible');
    }

    function updateLinkPreview(value) {
        preview.innerHTML = '';

        if (value.includes("open.spotify.com")) {
            const trackPart = value.split("track/")[1];
            const id = trackPart ? trackPart.split("?")[0] : "";
            if (!id) {
                preview.style.display = 'none';
                return;
            }
            preview.innerHTML = `
                <iframe src="https://open.spotify.com/embed/track/${id}?utm_source=generator"
                        width="100%" height="80" frameBorder="0"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>`;
            preview.style.display = 'block';
        }
        else if (value.includes("youtube.com/watch") || value.includes("youtu.be/")) {
            let id = "";
            if (value.includes("watch?v=")) id = value.split("v=")[1].split("&")[0];
            else if (value.includes("youtu.be/")) id = value.split("youtu.be/")[1].split("?")[0];
            if (!id) {
                preview.style.display = 'none';
                return;
            }
            preview.innerHTML = `
                <iframe width="100%" height="315"
                        src="https://www.youtube.com/embed/${id}"
                        title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen></iframe>`;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    function escapeHtml(s) {
        return s.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function initAudioPlayer(player) {
        const btn = player.querySelector('.audio-play-btn');
        const progressBar = player.querySelector('.audio-progress-bar');
        const progressContainer = player.querySelector('.audio-progress');
        const timeDisplay = player.querySelector('.audio-time');

        const audio = new Audio(btn.dataset.src);
        let isPlaying = false;

        function formatTime(s) {
            const m = Math.floor(s / 60);
            const sec = Math.floor(s % 60);
            return m + ':' + (sec < 10 ? '0' : '') + sec;
        }

        btn.addEventListener('click', () => {
            if (isPlaying) {
                audio.pause();
                btn.textContent = '▶';
            } else {
                audio.play();
                btn.textContent = '❚❚';
            }
            isPlaying = !isPlaying;
        });

        audio.addEventListener('timeupdate', () => {
            if (audio.duration) {
                progressBar.style.width = (audio.currentTime / audio.duration * 100) + '%';
                timeDisplay.textContent = formatTime(audio.currentTime) + ' / ' + formatTime(audio.duration);
            }
        });

        audio.addEventListener('ended', () => {
            isPlaying = false;
            btn.textContent = '▶';
            progressBar.style.width = '0%';
        });

        progressContainer.addEventListener('click', (e) => {
            if (audio.duration) {
                const rect = progressContainer.getBoundingClientRect();
                const ratio = (e.clientX - rect.left) / rect.width;
                audio.currentTime = ratio * audio.duration;
            }
        });
    }

    // Suchergebnisse ausblenden bei Klick außerhalb
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-container')) {
            searchResults.classList.remove('visible');
        }
    });

    // Formular absenden
    document.getElementById('musicForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);

        const response = await fetch('save_entry.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.text();
        document.getElementById('response').style.display = 'block';
        document.getElementById('response').innerHTML = result;
        e.target.reset();
        preview.innerHTML = '';
        preview.style.display = 'none';
    });
    </script>
</body>
</html>
