<?php
$result = null;
$error = null;

function renderSong($song) {
    $songEscaped = htmlspecialchars($song);
    if (filter_var($song, FILTER_VALIDATE_URL)) {
        return '<a href="' . $songEscaped . '" target="_blank" rel="noopener noreferrer">' . $songEscaped . '</a>';
    }
    return $songEscaped;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = hash('sha256', strtolower(trim($_POST['email'])));
    $assignmentsFile = 'output-data/assignments.json';

    if (!file_exists($assignmentsFile)) {
        $error = "Die Wichtel wurden noch nicht ausgelost.";
    } else {
        $assignments = json_decode(file_get_contents($assignmentsFile), true);

        if (!isset($assignments[$email])) {
            $error = "Zu dieser E-Mail-Adresse wurde kein Wichtel gefunden.";
        } else {
            $result = $assignments[$email];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Musikwichtel Geschenk abrufen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="wrapper">
    <header>
        <h1>DEIN MUSIKWICHTEL-GESCHENK</h1>
        <p>Gib deine E-Mail-Adresse ein, um dein Geschenk zu sehen.</p>
    </header>

    <form method="post" class="brut-form">
        <label for="email">Deine E-Mail-Adresse</label>
        <input type="email" id="email" name="email" required>
        <button type="submit" class="btn-primary">Abrufen</button>
    </form>

    <?php if ($error): ?>
        <div class="response"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result): ?>
        <div class="response">
            <h2>Dein Wichtelgeschenk</h2>
            <p><strong>Song:</strong> <?= renderSong($result['song']) ?></p>
            <?php if (!empty($result['message'])): ?>
            <br>
                <p><strong>Nachricht:</strong><br><?= nl2br(htmlspecialchars($result['message'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($result['embed'])): ?>
                <br>
                <div class="preview"><?= $result['embed'] ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
