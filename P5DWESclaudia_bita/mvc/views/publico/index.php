<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Resultados</title></head>
<body>

<h1>Resultados salud en Primera Persona</h1>
<nav>
  <?php if (!empty($_SESSION['id_user'])): ?>
    <?php if (($_SESSION['rol'] ?? '') === 'administrador'): ?>
      <p><a href="index.php?c=vistas&m=admin">Administración</a></p>
    <?php endif; ?>
    <a href="index.php?c=vistas&m=seleccionar">Cuestionarios</a> 
    <a href="index.php?c=login&m=logout">Cerrar sesión</a>
  <?php else: ?>
    <a href="index.php?c=login&m=loginForm">Iniciar sesión</a>
  <?php endif; ?>
</nav>

<h2><?= $totalParticipantes ?> participantes</h2>

<h3>Clasificación IMC</h3>
<table border="1">
  <tr><th>Clasificación</th><th>Participantes</th></tr>
  <?php foreach ($imcDistribucion as $f): ?>
    <tr><td><?= htmlspecialchars($f['clasificacion']) ?></td><td><?= $f['total'] ?></td></tr>
  <?php endforeach; ?>
</table>

<h3>Nivel de actividad física</h3>
<table border="1">
  <tr><th>Nivel</th><th>Participantes</th></tr>
  <?php foreach ($actividadNiveles as $f): ?>
    <tr><td><?= htmlspecialchars($f['nivel']) ?></td><td><?= $f['total'] ?></td></tr>
  <?php endforeach; ?>
</table>

<h3>Calidad del sueño</h3>
<table border="1">
  <tr><th>Calidad</th><th>Participantes</th></tr>
  <?php foreach ($suenioCalidad as $f): ?>
    <tr><td><?= htmlspecialchars($f['calidad']) ?></td><td><?= $f['total'] ?></td></tr>
  <?php endforeach; ?>
</table>

<h3>Adherencia dieta mediterránea</h3>
<table border="1">
  <tr><th>Adherencia</th><th>Participantes</th></tr>
  <?php foreach ($alimentacionAdherencia as $f): ?>
    <tr><td><?= htmlspecialchars($f['nivel']) ?></td><td><?= $f['total'] ?></td></tr>
  <?php endforeach; ?>
</table>
</body>
</html>