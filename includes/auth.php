<?php
require_once __DIR__ . '/config.php';

// ─── Iniciar sesión segura ─────────────────────
function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => SESSION_COOKIE_SECURE,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// ─── Login ────────────────────────────────────
function login(string $correo, string $password): array
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE correo = ? AND activo = 1 LIMIT 1");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        return ['ok' => false, 'msg' => 'Correo o contraseña incorrectos.'];
    }

    if (!password_verify($password, $usuario['password'])) {
        return ['ok' => false, 'msg' => 'Correo o contraseña incorrectos.'];
    }

    iniciarSesionSegura();
    session_regenerate_id(true);

    $_SESSION['uid']  = $usuario['id'];
    $_SESSION['rol']  = $usuario['rol'];
    $_SESSION['nombre'] = $usuario['nombre'];

    return ['ok' => true, 'rol' => $usuario['rol']];
}

// ─── Logout ───────────────────────────────────
function logout(): void
{
    iniciarSesionSegura();
    $_SESSION = [];
    $cookieParams = session_get_cookie_params();
    session_destroy();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $cookieParams['path'],
        'domain'   => $cookieParams['domain'],
        'secure'   => $cookieParams['secure'],
        'httponly' => $cookieParams['httponly'],
        'samesite' => $cookieParams['samesite'] ?? 'Lax',
    ]);
}

// ─── Verificar si está autenticado ────────────
function rolActual(): ?string
{
    iniciarSesionSegura();
    if (!isset($_SESSION['uid'])) {
        return null;
    }

    static $uidVerificado = null;
    static $rolVerificado = null;
    if ($uidVerificado === $_SESSION['uid']) {
        return $rolVerificado;
    }

    $stmt = getDB()->prepare('SELECT rol, activo FROM usuarios WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['uid']]);
    $usuario = $stmt->fetch();
    if (!$usuario || !(int) $usuario['activo'] || !in_array($usuario['rol'], ['admin', 'docente'], true)) {
        logout();
        return null;
    }

    $uidVerificado = $_SESSION['uid'];
    $rolVerificado = $usuario['rol'];
    $_SESSION['rol'] = $rolVerificado;
    return $rolVerificado;
}

function estaAutenticado(): bool
{
    return rolActual() !== null;
}

function esAdmin(): bool
{
    return rolActual() === 'admin';
}

function esDocente(): bool
{
    return in_array(rolActual(), ['admin', 'docente'], true);
}

// ─── Proteger rutas ───────────────────────────
function requerirAdmin(): void
{
    if (!esAdmin()) {
        if (estaAutenticado()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }
        header('Location: ' . BASE_URL . '/Admin/Login');
        exit;
    }
}

function requerirDocente(): void
{
    if (!esDocente()) {
        header('Location: ' . BASE_URL . '/Docente/Login');
        exit;
    }
}

// ─── CSRF Token ───────────────────────────────
function generarCSRF(): string
{
    iniciarSesionSegura();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verificarCSRF(string $token): bool
{
    iniciarSesionSegura();
    return isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

function campoCSRF(): string
{
    return '<input type="hidden" name="csrf_token" value="' . generarCSRF() . '">';
}

// ─── Subida de archivos segura ─────────────────
function inspeccionarArchivoSubido(string $ruta, string $nombreOriginal): ?array
{
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
    $formatos = [
        'jpg' => ['mime' => 'image/jpeg', 'mimes' => ['image/jpeg'], 'tipo' => 'imagen'],
        'jpeg' => ['mime' => 'image/jpeg', 'mimes' => ['image/jpeg'], 'tipo' => 'imagen'],
        'png' => ['mime' => 'image/png', 'mimes' => ['image/png'], 'tipo' => 'imagen'],
        'webp' => ['mime' => 'image/webp', 'mimes' => ['image/webp'], 'tipo' => 'imagen'],
        'gif' => ['mime' => 'image/gif', 'mimes' => ['image/gif'], 'tipo' => 'imagen'],
        'pdf' => ['mime' => 'application/pdf', 'mimes' => ['application/pdf'], 'tipo' => 'documento'],
        'doc' => [
            'mime' => 'application/msword',
            'mimes' => ['application/msword', 'application/x-ole-storage', 'application/vnd.ms-office'],
            'tipo' => 'documento',
        ],
        'ppt' => [
            'mime' => 'application/vnd.ms-powerpoint',
            'mimes' => ['application/vnd.ms-powerpoint', 'application/x-ole-storage', 'application/vnd.ms-office'],
            'tipo' => 'documento',
        ],
        'docx' => [
            'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'mimes' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip',
                'application/x-zip',
                'application/x-zip-compressed',
            ],
            'tipo' => 'documento',
        ],
        'pptx' => [
            'mime' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'mimes' => [
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip',
                'application/x-zip',
                'application/x-zip-compressed',
            ],
            'tipo' => 'documento',
        ],
    ];

    if (!isset($formatos[$extension]) || !is_file($ruta)) {
        return null;
    }

    $formato = $formatos[$extension];
    $mimeDetectado = (new finfo(FILEINFO_MIME_TYPE))->file($ruta);
    if (!is_string($mimeDetectado) || !in_array($mimeDetectado, $formato['mimes'], true)) {
        return null;
    }

    $firma = file_get_contents($ruta, false, null, 0, 12);
    if (!is_string($firma)) {
        return null;
    }

    switch ($extension) {
        case 'jpg':
        case 'jpeg':
            $firmaValida = substr($firma, 0, 3) === "\xFF\xD8\xFF";
            break;
        case 'png':
            $firmaValida = substr($firma, 0, 8) === "\x89PNG\r\n\x1A\n";
            break;
        case 'webp':
            $firmaValida = substr($firma, 0, 4) === 'RIFF' && substr($firma, 8, 4) === 'WEBP';
            break;
        case 'gif':
            $firmaValida = in_array(substr($firma, 0, 6), ['GIF87a', 'GIF89a'], true);
            break;
        case 'pdf':
            $firmaValida = substr($firma, 0, 5) === '%PDF-';
            break;
        case 'doc':
        case 'ppt':
            $firmaValida = substr($firma, 0, 8) === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1";
            break;
        case 'docx':
        case 'pptx':
            $firmaValida = substr($firma, 0, 4) === "PK\x03\x04";
            break;
        default:
            return null;
    }

    if (!$firmaValida) {
        return null;
    }

    if ($formato['tipo'] === 'imagen') {
        $datosImagen = getimagesize($ruta);
        if ($datosImagen === false || ($datosImagen['mime'] ?? null) !== $formato['mime']) {
            return null;
        }
    } elseif ($extension === 'docx' || $extension === 'pptx') {
        $archivoZip = new ZipArchive();
        $resultadoApertura = $archivoZip->open($ruta);
        if ($resultadoApertura !== true && $resultadoApertura !== ZipArchive::ER_OK) {
            return null;
        }

        $nombrePrincipal = $extension === 'docx' ? 'word/document.xml' : 'ppt/presentation.xml';
        $tipoPrincipal = $extension === 'docx'
            ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml'
            : 'application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml';
        $metadatos = $archivoZip->statName('[Content_Types].xml');
        $tiposContenido = is_array($metadatos) && ($metadatos['size'] ?? PHP_INT_MAX) <= 1048576
            ? $archivoZip->getFromName('[Content_Types].xml')
            : false;
        $paqueteValido = $archivoZip->locateName($nombrePrincipal) !== false
            && is_string($tiposContenido)
            && strpos($tiposContenido, $tipoPrincipal) !== false;
        $archivoZip->close();

        if (!$paqueteValido) {
            return null;
        }
    }

    return [
        'extension' => $extension,
        'mime' => $formato['mime'],
        'tipo' => $formato['tipo'],
    ];
}

function subirArchivo(array $file, string $subcarpeta, ?string $tipoPermitido = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'msg' => 'Error al subir el archivo.'];
    }

    $rutaTemporal = $file['tmp_name'] ?? '';
    $nombreOriginal = $file['name'] ?? '';
    $tamanio = is_string($rutaTemporal) && is_file($rutaTemporal) ? filesize($rutaTemporal) : false;
    if (!is_int($tamanio) || $tamanio <= 0) {
        return ['ok' => false, 'msg' => 'El archivo está vacío o no se pudo leer.'];
    }
    if ($tamanio > MAX_FILE_SIZE) {
        return ['ok' => false, 'msg' => 'El archivo supera 10 MB.'];
    }

    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
    if (
        in_array($extension, ['docx', 'pptx'], true)
        && !class_exists(ZipArchive::class)
    ) {
        return ['ok' => false, 'msg' => 'El servidor no tiene habilitada la extensión ZIP para validar archivos de Office.'];
    }

    $validacion = inspeccionarArchivoSubido($rutaTemporal, $nombreOriginal);
    if ($validacion === null) {
        return ['ok' => false, 'msg' => 'La extensión, el tipo MIME y el contenido del archivo no coinciden con un formato permitido.'];
    }
    if ($tipoPermitido !== null && $validacion['tipo'] !== $tipoPermitido) {
        return ['ok' => false, 'msg' => 'Solo se permiten imágenes JPG, PNG, WEBP o GIF.'];
    }

    $destDir = UPLOAD_PATH . $subcarpeta . DIRECTORY_SEPARATOR;
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
        return ['ok' => false, 'msg' => 'No se pudo preparar la carpeta para guardar el archivo.'];
    }

    $nombreGuardado = bin2hex(random_bytes(16)) . '.' . $validacion['extension'];
    if (!move_uploaded_file($rutaTemporal, $destDir . $nombreGuardado)) {
        return ['ok' => false, 'msg' => 'No se pudo guardar el archivo.'];
    }

    return [
        'ok'              => true,
        'nombre_original' => htmlspecialchars($nombreOriginal, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        'nombre_guardado' => $subcarpeta . '/' . $nombreGuardado,
        'tipo_mime'       => $validacion['mime'],
        'tamanio'         => $tamanio,
        'tipo'            => $validacion['tipo'],
    ];
}
