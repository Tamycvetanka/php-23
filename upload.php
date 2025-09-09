<?php
function showError($message) {
    echo "<div style='padding:10px; margin:20px; background-color:#f8d7da; 
                 color:#721c24; border:1px solid #f5c6cb; border-radius:5px;'>
            <strong>Greška:</strong> " . htmlspecialchars($message) . "
          </div>";
    echo "<a href='index.php'>← Nazad na upload formu</a>";
    exit;
}

// PROVERA DA LI JE POSLAT FAJL
if (!isset($_FILES['profileImage']) || $_FILES['profileImage']['error'] === UPLOAD_ERR_NO_FILE) {
    showError("Niste prosledili profilnu sliku!");
}

if ($_FILES['profileImage']['error'] !== UPLOAD_ERR_OK) {
    showError("Došlo je do greške prilikom učitavanja fajla.");
}

// DOZVOLJENE EKSTENZIJE
$allowedExtensions = ["jpg", "jpeg", "png", "gif"];

$imageName = $_FILES['profileImage']['name'];
$imageTmp  = $_FILES['profileImage']['tmp_name'];
$imageSize = $_FILES['profileImage']['size'];
$imageExt  = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

if (!in_array($imageExt, $allowedExtensions)) {
    showError("Format slike nije dobar, mora biti: " . implode(', ', $allowedExtensions));
}

// PROVERA VELIČINE FAJLA (max 2MB)
$maxFileSize = 2 * 1024 * 1024; // 2 MB
if ($imageSize > $maxFileSize) {
    showError("Slika je prevelika! Maksimalna veličina je 2MB.");
}

// PROVERA DIMENZIJA
list($width, $height) = getimagesize($imageTmp);
$maxWidth  = 1920;
$maxHeight = 1024;

if ($width > $maxWidth || $height > $maxHeight) {
    showError("Slika je prevelika! Dozvoljeno je maksimalno {$maxWidth}px širine i {$maxHeight}px visine. 
        Vaša slika je {$width}x{$height}px.");
}

// ČUVANJE SLIKE
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$uploadPath = $uploadDir . basename($imageName);
if (move_uploaded_file($imageTmp, $uploadPath)) {
    echo "<div style='padding:10px; margin:20px; background-color:#d4edda; 
                 color:#155724; border:1px solid #c3e6cb; border-radius:5px;'>
            ✅ Slika je uspešno uploadovana: " . htmlspecialchars($imageName) . "
          </div>";
    echo "<br><img src='uploads/" . htmlspecialchars($imageName) . "' style='max-width:300px; border:1px solid #ccc; margin:10px;'><br>";
    echo "<a href='index.php'>← Nazad na upload formu</a>";
} else {
    showError("Došlo je do greške pri čuvanju fajla.");
}
?>
