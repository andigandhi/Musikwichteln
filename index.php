<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>sonnenbrandi Musikwichteln 2026</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="wrapper">
        <header>
            <h1>sonnenbrandi MUSIKWICHTELN 2026</h1>
            <p>Teile deinen Song des Jahres</p>
        </header>


        <form id="musicForm" class="brut-form">
            <label for="song">Song suchen oder Link einfügen</label>
            <div class="search-container">
                <input type="text" id="song" name="song" required autocomplete="off" style="width: 100%">
                <div id="searchResults" class="search-results"></div>
            </div>
            <p class="search-hint">Tippe einen Songtitel für Vorschläge, oder füge direkt einen Link ein.</p>
            <div id="preview" class="preview" style="display: none;"></div>

            <label for="message">Persönliche Nachricht</label>
            <textarea id="message" name="message" rows="4"></textarea>

            <label for="email">Deine E-Mail (nur für den Versand deines Wichtel-Geschenks)</label>
            <input type="email" id="email" name="email" required>

            <button type="submit" class="btn-primary">Abschicken</button>
        </form>

        <div id="response" class="response" style="display: none;"></div>
    </main>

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
                        ${previewUrl ? `<audio controls style="width:100%;margin-top:0.5rem"><source src="${previewUrl}" type="audio/mp4">Dein Browser unterstützt keine Audio-Wiedergabe.</audio>` : ''}
                    </div>
                </div>
            `;
            preview.style.display = 'block';
        }

        searchResults.classList.remove('visible');
    }

    function updateLinkPreview(value) {
        preview.innerHTML = '';

        if (value.includes("open.spotify.com")) {
            const id = value.split("track/")[1].split("?")[0];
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
