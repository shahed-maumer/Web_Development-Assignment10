<?php

function generateCard($user) {
    echo "<div class='card'>";
    echo "<h2>{$user['name']}</h2>";
    echo "<p><strong>Age:</strong> {$user['age']}</p>";
    echo "<p><strong>Email:</strong> {$user['email']}</p>";
    echo "<p><strong>Job:</strong> {$user['job']}</p>";

    echo "<p><strong>Skills:</strong></p><ul>";

    foreach ($user["skills"] as $skill) {
        echo "<li>$skill</li>";
    }

    echo "</ul>";
    echo "</div>";
}

?>