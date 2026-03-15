<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Crear participante</title></head>
<body>

<h1>Crear participante</h1>
<p><a href="index.php?c=vistas&m=admin">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=usuario&m=crearParticipante">
  <p>Código de participante:
    <input type="number" name="cod_participante" min="1" required>
  </p>
  <p>
    <input type="submit" value="Crear">
  </p>
</form>

</body>
</html>