<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSesionSegura();
if (esAdmin()) {
  header('Location: ' . BASE_URL . '/Admin/Panel');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verificarCSRF($_POST['csrf_token'] ?? '')) {
    $error = 'Token inválido.';
  } else {
    $resultado = login(trim($_POST['correo'] ?? ''), $_POST['password'] ?? '');
    if ($resultado['ok'] && $resultado['rol'] === 'admin') {
      header('Location: ' . BASE_URL . '/Admin/Panel');
      exit;
    }
    $error = 'Acceso denegado o credenciales incorrectas.';
    logout(); // limpiar si era docente
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrador · CCAI LGAC</title>
  <link rel="stylesheet" href="../assets/css/main.css?v=<?= filemtime(__DIR__ . '/../assets/css/main.css') ?>">
  <script src="../assets/js/theme-toggle.js?v=<?= filemtime(__DIR__ . '/../assets/js/theme-toggle.js') ?>" defer></script>
  <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(LOGO_URL, ENT_QUOTES, 'UTF-8') ?>">
</head>

<body class="login-page">
  <div class="login-caja">
    <div class="login-brand">
      <img src="<?= htmlspecialchars(LOGO_URL, ENT_QUOTES, 'UTF-8') ?>" alt="Logo CCAI LGAC">
    </div>
    <h1>Administrador</h1>
    <p>Acceso restringido · Portal CCAI LGAC</p>
    <?php if ($error): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" novalidate>
      <?= campoCSRF() ?>
      <div class="campo">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" required autocomplete="email">
      </div>
      <div class="campo">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primario btn-bloque">Ingresar</button>
    </form>
    <p style="text-align:center;margin-top:1rem;font-size:.82rem;">
      <a href="recuperar_password.php">¿Olvidaste tu contraseña?</a><br>
      <a href="../docente/login.php">Soy docente →</a><br>
      <a href="../index.php">← Volver al portal público</a>
    </p>
  </div>
</body>

</html>