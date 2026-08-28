<?php
// Zentrales CSS für alle HTML-Emails
// Wird eingebunden in save_entry.php und output-data/wichteln.php

$EMAIL_CSS = "
body {
    background: #ffffff;
    font-family: 'Times New Roman', Times, serif;
    color: #000000;
    margin: 0;
    padding: 0;
    line-height: 1.6;
}
.wrapper {
    max-width: 600px;
    margin: 2rem auto;
    padding: 2rem;
}
h1 {
    font-size: 2rem;
    font-weight: normal;
    margin-bottom: 1rem;
}
p {
    margin-bottom: 1rem;
}
.song {
    margin-top: 1.5rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    border: 1px solid #000;
}
a {
    color: #000;
    text-decoration: underline;
}
";
