<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Calidad del sueño</title></head>
<body>

<h1>Índice de Calidad del Sueño de Pittsburgh (PSQI)</h1>
<p><a href="index.php?c=vistas&m=seleccionar">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=suenio&m=guardar">

  <p><strong>1. Durante el último mes, ¿cuál ha sido, normalmente, su hora de acostarse?</strong></p>
  <p><input type="time" name="hora_acostar" required></p>

  <p><strong>2. ¿Cuánto tiempo habrá tardado en dormirse, normalmente, las noches del último mes?</strong></p>
  <p>
    <label><input type="radio" name="latencia" value="0" required> Menos de 15 min</label>
    <label><input type="radio" name="latencia" value="1"> Entre 16-30 min</label>
    <label><input type="radio" name="latencia" value="2"> Entre 31-60 min</label>
    <label><input type="radio" name="latencia" value="3"> Más de 60 min</label>
  </p>

  <p><strong>3. Durante el último mes, ¿a qué hora se ha levantado habitualmente por la mañana?</strong></p>
  <p><input type="time" name="hora_levantar" required></p>

  <p><strong>4. ¿Cuántas horas calcula que habrá dormido verdaderamente cada noche durante el último mes?</strong></p>
  <p><input type="number" name="horas_dormidas" min="0" max="24" step="0.5"> horas</p>

  <p><strong>5. Durante el último mes, ¿cuántas veces ha tenido usted problemas para dormir a causa de:</strong></p>

  <p><strong>a) No poder conciliar el sueño en la primera media hora:</strong></p>
  <p>
    <label><input type="radio" name="p5a" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5a" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5a" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5a" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>b) Despertarse durante la noche o de madrugada:</strong></p>
  <p>
    <label><input type="radio" name="p5b" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5b" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5b" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5b" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>c) Tener que levantarse para ir al servicio:</strong></p>
  <p>
    <label><input type="radio" name="p5c" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5c" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5c" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5c" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>d) No poder respirar bien:</strong></p>
  <p>
    <label><input type="radio" name="p5d" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5d" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5d" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5d" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>e) Toser o roncar ruidosamente:</strong></p>
  <p>
    <label><input type="radio" name="p5e" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5e" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5e" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5e" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>f) Sentir frío:</strong></p>
  <p>
    <label><input type="radio" name="p5f" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5f" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5f" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5f" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>g) Sentir demasiado calor:</strong></p>
  <p>
    <label><input type="radio" name="p5g" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5g" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5g" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5g" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>h) Tener pesadillas o malos sueños:</strong></p>
  <p>
    <label><input type="radio" name="p5h" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5h" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5h" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5h" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>i) Sufrir dolores:</strong></p>
  <p>
    <label><input type="radio" name="p5i" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5i" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5i" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5i" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>j) Otras razones. Por favor descríbalas:</strong></p>
  <p><input type="text" name="p5j_descripcion" placeholder="opcional)" maxlength="255"></p>
  <p>
    <label><input type="radio" name="p5j" value="0"> Ninguna vez en el último mes</label>
    <label><input type="radio" name="p5j" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="p5j" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="p5j" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>6. Durante el último mes, ¿cómo valoraría en conjunto la calidad de su sueño?</strong></p>
  <p>
    <label><input type="radio" name="calidad_subjetiva" value="0" required> Muy buena</label>
    <label><input type="radio" name="calidad_subjetiva" value="1"> Bastante buena</label>
    <label><input type="radio" name="calidad_subjetiva" value="2"> Bastante mala</label>
    <label><input type="radio" name="calidad_subjetiva" value="3"> Muy mala</label>
  </p>

  <p><strong>7. Durante el último mes, ¿cuántas veces habrá tomado medicinas para dormir?</strong></p>
  <p>
    <label><input type="radio" name="medicacion" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="medicacion" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="medicacion" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="medicacion" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>8. Durante el último mes, ¿cuántas veces ha sentido somnolencia mientras conducía, comía o desarrollaba alguna otra actividad?</strong></p>
  <p>
    <label><input type="radio" name="somnolencia" value="0" required> Ninguna vez en el último mes</label>
    <label><input type="radio" name="somnolencia" value="1"> Menos de una vez a la semana</label>
    <label><input type="radio" name="somnolencia" value="2"> Una o dos veces a la semana</label>
    <label><input type="radio" name="somnolencia" value="3"> Tres o más veces a la semana</label>
  </p>

  <p><strong>9. Durante el último mes, ¿ha representado para usted mucho problema el tener ánimos para realizar alguna de las actividades detalladas en la pregunta anterior?</strong></p>
  <p>
    <label><input type="radio" name="animo" value="0" required> Ningún problema</label>
    <label><input type="radio" name="animo" value="1"> Sólo un leve problema</label>
    <label><input type="radio" name="animo" value="2"> Un problema</label>
    <label><input type="radio" name="animo" value="3"> Un grave problema</label>
  </p>

  <p><strong>10. ¿Duerme usted solo o acompañado?</strong></p>
  <p>
    <label><input type="radio" name="comp" value="solo" required> Solo</label>
    <label><input type="radio" name="comp" value="otra_habitacion"> Con alguien en otra habitación</label>
    <label><input type="radio" name="comp" value="misma_habitacion"> En la misma habitación, pero en otra cama</label>
    <label><input type="radio" name="comp" value="misma_cama"> En la misma cama</label>
  </p>

  <p>
    <input type="submit" value="Guardar">
    <input type="reset" value="Resetear">
  </p>

</form>
</body>
</html>
