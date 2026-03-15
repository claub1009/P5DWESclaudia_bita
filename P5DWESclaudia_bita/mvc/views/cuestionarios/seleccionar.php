<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Cuestionarios</title></head>
<body>

<h1>Cuestionarios</h1>
<nav>
  <a href="index.php?c=vistas&m=publico">Volver</a> 
</nav>

<?php if (!empty($error)): ?>
  <p><strong><?= htmlspecialchars($error) ?></strong></p>
<?php endif; ?>

<?php if (empty($_SESSION['cod_participante'])): ?>

  <p>Introduce tu código de participante:</p>
  <form method="POST" action="index.php?c=vistas&m=seleccionar">
    <fieldset>
      <legend>Identificación</legend>
      <p><label>Código de participante:<br>
        <input type="number" name="cod_participante" min="10001" required>
      </label></p>
      <p><input type="submit" value="Ver formularios"></p>
    </fieldset>
  </form>

<?php else: ?>

  <p>Participante: <?= $cod ?></p>
  <ul>
    <li><?= $estado['actividad']? 'Actividad física ya completado': '<a href="index.php?c=actividad&m=guardar">Actividad física (IPAQ-SF)</a>' ?></li>
    <li><?= $estado['alimentacion'] ? 'Dieta mediterránea ya completado': '<a href="index.php?c=dietamed&m=guardar">Adherencia a la dieta mediterránea</a>' ?></li>
    <li><?= $estado['antropometrico'] ? 'Valores antropométricos ya completado': '<a href="index.php?c=antropometrico&m=guardar">Registro antropométrico</a>' ?></li>
    <li><?= $estado['sueno']? 'Calidad del sueño ya completado' : '<a href="index.php?c=suenio&m=guardar">Calidad del sueño (PSQI)</a>' ?></li>
  </ul>

<?php endif; ?>

</body>
</html>