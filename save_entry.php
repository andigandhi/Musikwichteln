<?php
$dataFile = 'data.json';

function detectEmbed($song) {
    if (strpos($song, 'spotify.com/track') !== false) {
        $id = explode('track/', $song)[1];
        $id = explode('?', $id)[0];
        return '<iframe style="border-radius:12px" src="https://open.spotify.com/embed/track/' . $id . '?utm_source=generator" width="100%" height="80" frameBorder="0" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>';
    }

    if (strpos($song, 'youtube.com/watch') !== false || strpos($song, 'youtu.be/') !== false) {
        if (strpos($song, 'watch?v=') !== false) {
            $id = explode('v=', $song)[1];
            $id = explode('&', $id)[0];
        } else {
            $id = explode('youtu.be/', $song)[1];
            $id = explode('?', $id)[0];
        }
        return '<iframe width="100%" height="180" src="https://www.youtube.com/embed/' . $id . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    }

    return null;
}

$newEntry = [
    'name' => htmlspecialchars($_POST['name']),
    'email' => htmlspecialchars($_POST['email']),
    'song' => htmlspecialchars($_POST['song']),
    'message' => htmlspecialchars($_POST['message']),
    'embed' => detectEmbed($_POST['song']),
    'timestamp' => date('c')
];

if (file_exists($dataFile)) {
    $entries = json_decode(file_get_contents($dataFile), true);
} else {
    $entries = [];
}

$entries[] = $newEntry;
file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT));

echo "<p>🎁 Danke, {$newEntry['name']}! Dein Song wurde gespeichert.</p>";
if ($newEntry['embed']) {
    echo "<div style='margin-top:1rem;'>{$newEntry['embed']}</div>";
}
?>
