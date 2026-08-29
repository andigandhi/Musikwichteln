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
    <link rel="stylesheet" href="https://unpkg.com/98.css@0.1.18/dist/98.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #c0c0c0; padding: 2rem; font-family: 'Pixelated MS Sans Serif', Arial, sans-serif;">

<div style="max-width: 600px; margin: 2rem auto;">
    <img src="logo.png" alt="Musikwichteln Logo" style="display: block; margin: 0 auto 1rem auto; width: 100%;">
    <p>Gib deine E-Mail-Adresse ein, um dein Geschenk zu sehen.</p>

        <form method="post">
            <div class="field-row-stretch">
                <label for="email">Deine E-Mail-Adresse</label>
                <input type="email" id="email" name="email" required style="width: 100%">
            </div>
            <div class="field-row" style="justify-content: flex-end; margin-top: 12px;">
                <button type="submit" class="btn-primary">Abrufen</button>
            </div>
        </form>

        <?php if ($error): ?>
            <div class="sunken-panel" style="margin-top: 12px; padding: 8px; color: #a00;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($result): ?>
            <fieldset style="margin-top: 12px;">
                <legend>Dein Wichtelgeschenk</legend>
                <p><strong>Song:</strong> <?= renderSong($result['song']) ?></p>
                <?php if (!empty($result['message'])): ?>
                    <p><strong>Nachricht:</strong><br><?= nl2br($result['message']) ?></p>
                <?php endif; ?>
                <?php if (!empty($result['embed'])): ?>
                    <div class="sunken-panel" style="margin-top: 8px; padding: 4px;"><?= $result['embed'] ?></div>
                <?php endif; ?>
            </fieldset>
        <?php endif; ?>
</div>

</body>
</html>
