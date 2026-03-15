<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Registro antropométrico · Salud en Primera Persona</title></head>
<body>

<h1>Registro de Valores Antropométricos</h1>
<p><a href="index.php?c=vistas&m=seleccionar">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=antropometrico&m=guardar">

  <input type="hidden" name="cod_participante" value="<?= htmlspecialchars($codParticipante ?? '') ?>">

  <fieldset>
    <legend>1. Identificación del participante</legend>

    <p><strong>Centro educativo:</strong></p>
    <p>
      <label><input type="radio" name="centro_educativo" value="IES Lorenzo Hervás y Panduro" required> IES "Lorenzo Hervás y Panduro"</label><br>
      <label><input type="radio" name="centro_educativo" value="IES Fernando Zóbel"> IES "Fernando Zóbel"</label><br>
      <label><input type="radio" name="centro_educativo" value="CIFP Nº1 Cuenca"> CIFP Nº1 Cuenca</label>
    </p>

    <p><strong>Familia profesional:</strong></p>
    <p>
      <label><input type="radio" name="familia_profesional" value="Sanidad" required> Sanidad</label><br>
      <label><input type="radio" name="familia_profesional" value="Seguridad y Medio Ambiente"> Seguridad y Medio Ambiente</label><br>
      <label><input type="radio" name="familia_profesional" value="Informática y Comunicaciones"> Informática y Comunicaciones</label>
    </p>

    <p><strong>Edad (años):</strong>
      <input type="number" name="edad" min="0" max="127" required>
    </p>

    <p><strong>Sexo:</strong></p>
    <p>
      <label><input type="radio" name="sexo" value="Mujer" required> Mujer</label><br>
      <label><input type="radio" name="sexo" value="Hombre"> Hombre</label><br>
      <label><input type="radio" name="sexo" value="Prefiere no indicar"> Prefiere no indicar</label>
    </p>
  </fieldset>

  <fieldset>
    <legend>2. Medidas antropométricas básicas</legend>
    <p><strong>1. Peso corporal (kg):</strong>
      <input type="number" name="peso" step="0.01" min="0" max="999.99">
    </p>

    <p><strong>2. Altura (m):</strong>
      <input type="number" name="altura" step="0.01" min="0" max="9.99">
    </p>
  </fieldset>
  <fieldset>
    <legend>4. Perímetros corporales</legend>
    <!-- Ant5 decimal(5,2) → max 999.99 -->
    <p><strong>5. Perímetro de cintura (cm):</strong>
      <input type="number" name="cintura" step="0.01" min="0" max="999.99">
    </p>
    <!-- Ant6 decimal(5,2) → max 999.99 -->
    <p><strong>6. Perímetro de cadera (cm):</strong>
      <input type="number" name="cadera" step="0.01" min="0" max="999.99">
    </p>
  </fieldset>

  <fieldset>
    <legend>5. Pliegues y perímetros musculares</legend>
    <p><strong>9. Pliegue cutáneo tricipital (mm):</strong>
      <input type="number" name="pliegue_tricipital" step="0.01" min="0" max="999.99">
    </p>
  
    <p><strong>10. Perímetro del brazo relajado (cm):</strong>
      <input type="number" name="perimetro_brazo_relajado" step="0.01" min="0" max="999.99">
    </p>
   
    <p><strong>11. Perímetro muscular del brazo — PMB (cm):</strong>
      <input type="number" name="pmb" step="0.01" min="0" max="999.99">
    </p>
  </fieldset>

  <fieldset>
    <legend>6. Composición corporal por bioimpedancia</legend>
    <p><strong>12. Masa muscular total (%):</strong>
      <input type="number" name="masa_muscular_pct" step="0.01" min="0" max="999.99">
    </p>
 
    <p><strong>13. Grasa corporal total (%):</strong>
      <input type="number" name="grasa_corporal_pct" step="0.01" min="0" max="99.99">
    </p>
    <p><strong>14. Hidratación corporal (%):</strong>
      <input type="number" name="hidratacion" step="0.01" min="0" max="99.99">
    </p>

    <p><strong>15. Grasa visceral (nivel):</strong>
      <input type="number" name="grasa_visceral" min="0" max="127">
    </p>

    <p><strong>16. Masa ósea (kg):</strong>
      <input type="number" name="masa_osea" step="0.01" min="0" max="99.99">
    </p>
    <p><strong>17. Edad metabólica:</strong>
      <input type="number" name="edad_metabolica" min="0" max="127">
    </p>
  </fieldset>

  <fieldset>
    <legend>7. Distribución segmentaria</legend>
    <p><strong>18. Distribución de masa muscular por extremidades</strong></p>

    <p>
      Brazo derecho: <input type="number" name="musc_brazo_der" step="0.01" min="0" max="999.99"><br>
      Brazo izquierdo: <input type="number" name="musc_brazo_izq" step="0.01" min="0" max="999.99"><br>
      Pierna derecha: <input type="number" name="musc_pierna_der" step="0.01" min="0" max="999.99"><br>
      Pierna izquierda: <input type="number" name="musc_pierna_izq" step="0.01" min="0" max="999.99">
    </p>
    <p><strong>19. Distribución de grasa corporal por extremidades</strong></p>
    <p>
      Brazo derecho: <input type="number" name="grasa_brazo_der" step="0.01" min="0" max="999.99"><br>
      Brazo izquierdo: <input type="number" name="grasa_brazo_izq" step="0.01" min="0" max="999.99"><br>
      Pierna derecha: <input type="number" name="grasa_pierna_der" step="0.01" min="0" max="999.99"><br>
      Pierna izquierda: <input type="number" name="grasa_pierna_izq" step="0.01" min="0" max="999.99">
    </p>
  </fieldset>

  <fieldset>
    <legend>8. Variables fisiológicas</legend>
   
    <p><strong>20. Frecuencia cardíaca en reposo (lpm):</strong>
      <input type="number" name="frecuencia_cardiaca" min="0" max="127">
    </p>
  </fieldset>

  <fieldset>
    <legend>9. Observaciones</legend>
    <p><textarea name="observaciones" rows="4" cols="60"
       placeholder="Condiciones de la prueba, incidencias, postura, etc."></textarea></p>
  </fieldset>

  <p>
    <input type="submit" value="Guardar">
    <input type="reset" value="Limpiar">
  </p>

</form>
</body>
</html>