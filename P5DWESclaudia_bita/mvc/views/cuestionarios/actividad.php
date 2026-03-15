<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Actividad física</title></head>
<body>

<h1>Cuestionario Internacional de Actividad Física</h1>
<p><a href="index.php?c=vistas&m=seleccionar">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=actividad&m=guardar">
  <fieldset>
    <legend>Referente a los últimos 7 días:</legend>

    <p><strong>Actividad vigorosa</strong></p>
    <p><strong>1.</strong> ¿En cuántos días realizó actividades físicas intensas tales como levantar pesos pesados, cavar, hacer ejercicios aeróbicos o andar rápido en bicicleta?</p>
    <p>
      <label>Días por semana:
        <input type="number" name="dias_vigorosa" min="0" max="7">
      </label>
      <br>
      <label><input type="checkbox" name="sin_actividad_vigorosa" value="1"> Ninguna (saltar a la 3)</label>
    </p>
    <p><strong>2.</strong> ¿Cuántos minutos por día?</p>
    <p>
      <label>Minutos: <input type="number" name="minutos_vigorosa" min="1" max="1440"></label>
      <br>
      <label><input type="checkbox" name="ns_vigorosa" value="1"> No sabe</label>
    </p>
    <br><br>
    <p><strong>Actividad moderada</strong></p>
    <p><strong>3.</strong> ¿En cuántos días hizo actividades físicas moderadas tales como transportar pesos livianos, o andar en bicicleta a velocidad regular? No incluya caminar</p>
    <p>
      <label>Días por semana:
        <input type="number" name="dias_moderada" min="0" max="7">
      </label>
      <br>
      <label><input type="checkbox" name="sin_actividad_moderada" value="1"> Ninguna (saltar a la 5)</label>
    </p>
    <p><strong>4.</strong> ¿Cuántos minutos por día?</p>
    <p>
      <label>Minutos: <input type="number" name="minutos_moderada" min="1" max="1440" ></label>
      <br>
      <label><input type="checkbox" name="ns_moderada" value="1"> No sabe</label>
    </p>

    <br><br>
    <p><strong>Caminata</strong></p>
    <p><strong>5.</strong> ¿En cuántos días caminó por lo menos 10 minutos seguidos?</p>
    <p>
      <label>Días por semana:
        <input type="number" name="dias_caminata" min="0" max="7">
      </label>
      <br>
      <label><input type="checkbox" name="sin_caminata" value="1"> Ninguna (saltar a la 7)</label>
    </p>
    <p><strong>6.</strong> ¿Cuántos minutos por día?</p>
    <p>
      <label>Minutos: <input type="number" name="minutos_caminata" min="10" max="1440"></label>
      <br>
      <label><input type="checkbox" name="ns_caminata" value="1"> No sabe</label>
    </p>
    <br><br>
    <p><strong>Tiempo sentado </strong></p>
    <p><strong>7.</strong> ¿Cuánto tiempo pasó sentado durante un día hábil?</p>
    <p>
      <label>Minutos: <input type="number" name="minutos_sentado" min="1" max="1440"></label>
      <br>
      <label><input type="checkbox" name="ns_sentado" value="1"> No sabe</label>
    </p>

    <p>
      <input type="submit" value="Guardar">
      <input type="reset"  value="Limpiar">
    </p>
  </fieldset>
</form>
</body>
</html>