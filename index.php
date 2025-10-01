<?php include __DIR__ . '/partials/header.php'; ?>
<div class="hero text-center">
<img src="/assets/logo.png" alt="logo" height="72" />
<h1 class="mt-3">CardioCare</h1>
<p class="lead">Control y monitoreo para pacientes con problemas cardíacos.</p>
<div class="d-flex gap-2 justify-content-center">
<a href="/login.php?as=paciente" class="btn btn-danger">Ingresar como Paciente</a>
<a href="/login.php?as=medico" class="btn btn-outline-danger">Ingresar como Médico</a>
<a href="/login.php?as=admin" class="btn btn-secondary">Administrador</a>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>