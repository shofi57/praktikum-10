
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");

    if ($nama == "") {
        echo "Input nama tidak boleh kosong!";
    } else {
        echo "Halo, " . htmlspecialchars($nama) . "! Selamat datang di AJAX!";
    }

} else {
    echo "Permintaan tidak valid.";
}

?>
