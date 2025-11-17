<?php
// Configurazione
$uploadDir = 'uploads/';
$outputDir = 'reduced/';
 
// Crea directory se non esistono
foreach ([$uploadDir, $outputDir] as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}
clearDirectory($uploadDir);
clearDirectory($outputDir);

// Funzione per svuotare una cartella
function clearDirectory($dir) {
    $files = glob($dir . '*');
    foreach ($files as $file) {
        is_dir($file) ? rmdir($file) : unlink($file);
    }
}

// Verifica limiti PHP
$maxFileSize = min(
    (int)str_replace('M', '', ini_get('upload_max_filesize')) * 1024 * 1024,
    (int)str_replace('M', '', ini_get('post_max_size')) * 1024 * 1024
);
 
// Funzione per elaborare le immagini con GD
function processImage($filePath, $outputPath, $maxWidth, $maxHeight, $quality) {
    try {
        if (!extension_loaded('gd')) {
            return "Errore: La libreria GD non è disponibile.";
        }
 
        // Determina il tipo di immagine
        $info = getimagesize($filePath);
        switch ($info[2]) {
            case IMAGETYPE_JPEG:
                $img = imagecreatefromjpeg($filePath);
                break;
            case IMAGETYPE_PNG:
                $img = imagecreatefrompng($filePath);
                break;
            case IMAGETYPE_GIF:
                $img = imagecreatefromgif($filePath);
                break;
            default:
                return "Errore: Formato immagine non supportato.";
        }
 
        // Ridimensiona
        $width = imagesx($img);
        $height = imagesy($img);
        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = $width * $ratio;
        $newHeight = $height * $ratio;
 
        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
 
        // Salva con qualità (output sempre in JPEG)
        imagejpeg($resized, $outputPath, $quality);
 
        // Libera memoria
        imagedestroy($img);
        imagedestroy($resized);
 
        return file_exists($outputPath) ? $outputPath : "Errore: Il file di output non è stato creato.";
    } catch (Exception $e) {
        return "Errore durante l'elaborazione: " . $e->getMessage();
    }
}
 
// Gestione upload
$message = '';
$downloadLink = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
 
    // Controlla errori e tipo file
    if ($file['error'] === UPLOAD_ERR_OK && in_array($file['type'], $allowedTypes)) {
        if ($file['size'] > $maxFileSize) {
            $message = "Errore: Il file supera il limite di " . ($maxFileSize / (1024 * 1024)) . " MB.";
        } else {
            $filename = uniqid() . '_' . basename($file['name']);
            $uploadPath = $uploadDir . $filename;
            $outputPath = $outputDir . preg_replace('/\.\w+$/', '.jpg', $filename); // Output sempre JPG
 
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $result = processImage(
                    $uploadPath,
                    $outputPath,
                    $_POST['max_width'] ?? 1920,
                    $_POST['max_height'] ?? 1080,
                    $_POST['quality'] ?? 85
                );
 
                if (file_exists($result)) {
                    $message = "Immagine elaborata con successo!";
                    $downloadLink = $result;
                } else {
                    $message = $result; // Mostra l'errore specifico
                }
            } else {
                $message = "Errore durante il caricamento del file.";
            }
        }
    } else {
        $message = "Errore: Formato non supportato o problema nel caricamento.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Squeeze</title>
    <link rel="icon" href="logo.ico" type="image/ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <img class="logo" src="logo.ico" alt="Squeeze Ball">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Seleziona un'immagine (max <?php echo $maxFileSize / (1024 * 1024); ?> MB):</label>
                <div class="file-upload-area" id="file-upload-area">
                    <p>Trascina il file qui o clicca per selezionare un file</p>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/gif" class="file-input" id="file-input" required>
                    <div class="preview-container" id="preview-container">
                        <p>Anteprima:</p>
                        <img id="preview-image" src="" alt="Anteprima immagine">
                    </div>
                </div>
            </div>
 
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Larghezza max (px):</label>
                    <input type="number" name="max_width" class="form-control" value="1920" min="1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Altezza max (px):</label>
                    <input type="number" name="max_height" class="form-control" value="1080" min="1" required>
                </div>
            </div>
 
            <div class="mb-3">
                <label class="form-label">Qualità:</label>
                <div class="progress progress-container">
                    <div id="progressBar" class="progress-bar progress-bar-animated" role="progressbar" style="width: 85%;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%</div>
                </div>
                <input type="range" id="quality" name="quality" class="form-control range-input" value="85" min="0" max="100" required>
            </div>
 
            <button id="squeeze" type="submit" class="btn btn-primary w-100">Elabora Immagine</button>
        </form>
 
        <?php if (!empty($message)): ?>
            <div class="alert mt-3 <?php echo $downloadLink ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
                <?php if ($downloadLink): ?>
                    <br><a href="<?php echo htmlspecialchars($downloadLink); ?>" class="btn btn-success mt-2 w-100" download>Scarica Immagine</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
