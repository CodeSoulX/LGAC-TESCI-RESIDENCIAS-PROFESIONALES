<?php
require_once __DIR__ . '/includes/config.php';

$relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string) ($_GET['archivo'] ?? ''));
$uploadRoot = realpath(UPLOAD_PATH);
$imagePath = $uploadRoot === false || $relativePath === ''
    ? false
    : realpath($uploadRoot . DIRECTORY_SEPARATOR . $relativePath);

if (
    $imagePath === false
    || !is_file($imagePath)
    || strncasecmp($imagePath, $uploadRoot . DIRECTORY_SEPARATOR, strlen($uploadRoot . DIRECTORY_SEPARATOR)) !== 0
) {
    http_response_code(404);
    exit('Imagen no encontrada.');
}

$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $fileInfo->file($imagePath);
if (!in_array($mimeType, ALLOWED_IMAGES, true)) {
    http_response_code(404);
    exit('Imagen no encontrada.');
}

$imageUrl = UPLOAD_URL . str_replace('%2F', '/', rawurlencode(str_replace(DIRECTORY_SEPARATOR, '/', $relativePath)));
$title = htmlspecialchars(basename($imagePath), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> · CCAI LGAC</title>
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(LOGO_URL, ENT_QUOTES, 'UTF-8') ?>">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: #18202b;
        }

        img {
            display: block;
            max-width: 100%;
            max-height: 100vh;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $title ?>">
</body>
</html>
