<?php
echo "<h1>Form Sonuçları</h1>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>POST ile Gelen Veriler:</h3>";
    foreach ($_POST as $key => $value) {
        echo "<b>" . ucfirst($key) . ":</b> " . htmlspecialchars($value) . "<br>";
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {
    echo "<h3>GET ile Gelen Veriler:</h3>";
    foreach ($_GET as $key => $value) {
        echo "<b>" . ucfirst($key) . ":</b> " . htmlspecialchars($value) . "<br>";
    }
} else {
    echo "Henüz bir form gönderilmedi.";
}
?>