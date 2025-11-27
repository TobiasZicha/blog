<?php

function shortText($text, $length = 100) {
    return mb_substr($text, 0, $length) . "...";
}

function getPostById($posts, $id) {
    foreach($posts as $p) {
        if ($p["id"] == $id) {
            return $p;
        }
    }
    return null;
}

function printFormData() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        echo "<h3>Odeslaný formulář:</h3>";
        echo "<p><strong>Jméno:</strong> " . htmlspecialchars($_POST["name"]) . "</p>";
        echo "<p><strong>E-mail:</strong> " . htmlspecialchars($_POST["email"]) . "</p>";
        echo "<p><strong>Zpráva:</strong> " . nl2br(htmlspecialchars($_POST["message"])) . "</p>";
    }
}
