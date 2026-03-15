<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Datos participante</title></head>
<body>

<h1>Participante <?= $participante['cod_participante'] ?></h1>
<p><a href="index.php?c=vistas&m=admin">Volver</a></p>

<table border="1">
  <tr><th>Centro</th><td><?= htmlspecialchars($participante['centro_educativo']) ?></td></tr>
  <tr><th>Familia profesional</th><td><?= htmlspecialchars($participante['familia_profesional']) ?></td></tr>
  <tr><th>Edad</th><td><?= $participante['edad'] ?></td></tr>
  <tr><th>Sexo</th><td><?= htmlspecialchars($participante['sexo']) ?></td></tr>
</table>

<h2>Cuestionarios</h2>
<?php
$etiquetas = [
  'actividad'=> 'Actividad física',
  'alimentacion' => 'Dieta mediterránea',
  'antropometrico' => 'Valores antropométricos',
  'sueno' => 'Sueño (PSQI)',];
?>
<ul>
  <?php foreach ($etiquetas as $t => $etiqueta):
    $completado = $estado[$t] ?? false;
  ?>
  <li>
    <?php if ($completado): ?>
      <a href="index.php?c=vistas&m=resultados&cod=<?= $participante['cod_participante'] ?>&tipo=<?= $t ?>"><?= $etiqueta ?></a>
    <?php else: ?>
      <?= $etiqueta ?> (no completado)
    <?php endif; ?>
  </li>
  <?php endforeach; ?>
</ul>

<?php if ($datos === null && $tipo === null): ?>

<?php elseif ($tipo === 'actividad'): ?>
  <h2>Actividad física</h2>
  <table border="1">
    <tr><th>Días vigorosa</th><td><?= $datos['AcF1'] ?? '-' ?></td></tr>
    <tr><th>Min. vigorosa</th><td><?= $datos['AcF2'] == -1 ? 'No sabe' : ($datos['AcF2'] ?? '-') ?></td></tr>
    <tr><th>Días moderada</th><td><?= $datos['AcF3'] ?? '-' ?></td></tr>
    <tr><th>Min. moderada</th><td><?= $datos['AcF4'] == -1 ? 'No sabe' : ($datos['AcF4'] ?? '-') ?></td></tr>
    <tr><th>Días caminata</th><td><?= $datos['AcF5'] ?? '-' ?></td></tr>
    <tr><th>Min. caminata</th><td><?= $datos['AcF6'] == -1 ? 'No sabe' : ($datos['AcF6'] ?? '-') ?></td></tr>
    <tr><th>Min. sentado/día</th><td><?= $datos['AcF7'] == -1 ? 'No sabe' : ($datos['AcF7'] ?? '-') ?></td></tr>
    <tr><th>MET total</th><td><?= $datos['met_total'] ?></td></tr>
    <tr><th>Nivel</th><td><?= htmlspecialchars($datos['nivel']) ?></td></tr>
  </table>

<?php elseif ($tipo === 'alimentacion'): ?>
  <h2>Dieta mediterránea</h2>
  <table border="1">
    <?php for ($i = 1; $i <= 14; $i++): ?>
      <tr><th>Pregunta <?= $i ?></th><td><?= $datos["Ali$i"] ?></td></tr>
    <?php endfor; ?>
    <tr><th>Puntuación</th><td><strong><?= $datos['puntuacion'] ?> / 14</strong></td></tr>
    <tr><th>Nivel</th><td><strong><?= htmlspecialchars($datos['nivel']) ?></strong></td></tr>
  </table>

<?php elseif ($tipo === 'antropometrico'): ?>
  <h2>Valores antropométricos</h2>
  <table border="1">
    <tr><th>Peso (kg)</th><td><?= $datos['Ant1'] ?? '-' ?></td></tr>
    <tr><th>Talla (cm)</th><td><?= $datos['Ant2'] ?? '-' ?></td></tr>
    <tr><th>IMC</th><td><?= $datos['Ant3'] ?? '-' ?></td></tr>
    <tr><th>Clasificación IMC</th><td><?= htmlspecialchars($datos['Ant4'] ?? '-') ?></td></tr>
    <tr><th>Cintura (cm)</th><td><?= $datos['Ant5'] ?? '-' ?></td></tr>
    <tr><th>Cadera (cm)</th><td><?= $datos['Ant6'] ?? '-' ?></td></tr>
    <tr><th>ICC</th><td><?= $datos['Ant7'] ?? '-' ?></td></tr>
    <tr><th>ICA</th><td><?= $datos['Ant8'] ?? '-' ?></td></tr>
    <tr><th>Frec. cardíaca (lpm)</th><td><?= $datos['Ant20'] ?? '-' ?></td></tr>
    <tr><th>Observaciones</th><td><?= htmlspecialchars($datos['Ant21'] ?? '-') ?></td></tr>
  </table>

<?php elseif ($tipo === 'sueno'): ?>
  <h2>Calidad del sueño (PSQI)</h2>
  <table border="1">
    <tr><th>Hora acostarse</th><td><?= $datos['Sue1'] ?></td></tr>
    <tr><th>Hora levantarse</th><td><?= $datos['Sue3'] ?></td></tr>
    <tr><th>Horas dormidas</th><td><?= $datos['Sue4'] ?></td></tr>
    <tr><th>Eficiencia (%)</th><td><?= $datos['eficiencia'] ?? '-' ?></td></tr>
    <tr><th>PSQI Total</th><td><strong><?= $datos['total'] ?> / 21</strong></td></tr>
    <tr><th>Calidad</th><td><strong><?= htmlspecialchars($datos['calidad']) ?></strong></td></tr>
  </table>

<?php endif; ?>
</body>
</html>