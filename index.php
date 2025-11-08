<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>sonnenbrandi Musikwichteln 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="wrapper">
        <header>
            <h1>sonnenbrandi MUSIKWICHTELN 2025</h1>
            <p>Teile deinen Song des Jahres</p>
        </header>


        <form id="musicForm" class="brut-form">
            <label for="song">Ein Songtitel oder Spotify-/YouTube-Link</label>
            <input type="text" id="song" name="song" required>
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

    // Vorschau-Funktion für Youtube und Spotify
    const songInput = document.getElementById('song');
    const preview = document.getElementById('preview');

    songInput.addEventListener('input', () => {
        const value = songInput.value.trim();
        preview.innerHTML = "";

        if (value.includes("open.spotify.com")) {
            const id = value.split("track/")[1].split("?")[0];
            preview.innerHTML = `
                <iframe src="https://open.spotify.com/embed/track/${id}?utm_source=generator"
                        width="100%" height="80" frameBorder="0"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>`;
            document.getElementById('preview').style.display = "block";
        }
        else if (value.includes("youtube.com/watch") || value.includes("youtu.be/")) {
            let id = "";
            if (value.includes("watch?v=")) id = value.split("v=")[1].split("&")[0];
            else if (value.includes("youtu.be/")) id = value.split("youtu.be/")[1].split("?")[0];
            preview.innerHTML = `
                <iframe width="100%" height="320"
                        src="https://www.youtube.com/embed/${id}"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>`;
            document.getElementById('preview').style.display = "block";
        } else {
            document.getElementById('preview').style.display = "none";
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
        document.getElementById('response').style.display = "block";
        document.getElementById('response').innerHTML = result;
        e.target.reset();
        preview.innerHTML = "";
    });
    </script>
</body>
</html>
