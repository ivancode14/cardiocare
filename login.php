<?php
require_once __DIR__ . '/includes/auth.php';
$pref = $_GET['as'] ?? '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$correo = trim($_POST['correo'] ?? '');
$pass = $_POST['contrasena'] ?? '';
$usuario = buscar_usuario_por_correo($correo);
if ($usuario && password_verify($pass, $usuario['contrasena_hash'])) {
$_SESSION['usuario'] = $usuario;
if ($usuario['rol']==='paciente') header('Location: /paciente/inicio.php');
elseif ($usuario['rol']==='medico') header('Location: /medico/inicio.php');
else header('Location: /admin/inicio.php');
exit;
} else { $error = 'Credenciales inválidas'; }
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card card-clean shadow-sm">
<div class="card-body">
<h3 class="mb-3">Iniciar sesión <?= $pref? '(' . htmlspecialchars($pref) . ')': '' ?></h3>
<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
<form method="post" autocomplete="off">
<div class="mb-3">
<label class="form-label">Correo</label>
<input type="email" name="correo" class="form-control" required />
</div>
<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" name="contrasena" class="form-control" required />
</div>
<button class="btn btn-danger w-100">Ingresar</button>
</form>
</div>
</div>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>