<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Dieta mediterránea</title></head>
<body>

<h1>Cuestionario de Adherencia a la Dieta Mediterránea</h1>
<p><a href="index.php?c=vistas&m=seleccionar">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=dietamed&m=guardar">

  <p><strong>1. ¿Usa usted el aceite de oliva como principal grasa para cocinar?</strong></p>
  <p>
    <label><input type="radio" name="p1" value="1" required> Sí</label>
    <label><input type="radio" name="p1" value="0"> No</label>
  </p>

  <p><strong>2. ¿Cuánto aceite de oliva consume en total al día (incluyendo el usado para freír, el de las comidas fuera de casa, las ensaladas, etc.)?</strong></p>
  <p>
    <label><input type="radio" name="p2" value="1" required> Dos o más cucharadas</label>
    <label><input type="radio" name="p2" value="0"> Menos de dos cucharadas</label>
  </p>

  <p><strong>3. ¿Cuántas raciones de verdura u hortalizas consume al día (las guarniciones o acompañamientos contabilizan como ½ ración)?</strong></p>
  <p>
    <label><input type="radio" name="p3" value="1" required> Dos o más al día (al menos una de ellas en ensalada o cruda)</label>
    <label><input type="radio" name="p3" value="0"> Menos de dos raciones</label>
  </p>

  <p><strong>4. ¿Cuántas piezas de fruta (incluyendo zumo natural) consume al día?</strong></p>
  <p>
    <label><input type="radio" name="p4" value="1" required> Tres o más al día</label>
    <label><input type="radio" name="p4" value="0"> Menos de tres</label>
  </p>

  <p><strong>5. ¿Cuántas raciones de carnes rojas, hamburguesas, salchichas o embutidos consume al día (una ración equivale a 100-150 gr)?</strong></p>
  <p>
    <label><input type="radio" name="p5" value="1" required> Menos de una al día</label>
    <label><input type="radio" name="p5" value="0"> Más de una ración</label>
  </p>

  <p><strong>6. ¿Cuántas raciones de mantequilla, margarina o nata consume al día (una porción individual equivale a 12 gr)?</strong></p>
  <p>
    <label><input type="radio" name="p6" value="1" required> Menos de una al día</label>
    <label><input type="radio" name="p6" value="0"> Más de una ración</label>
  </p>

  <p><strong>7. ¿Cuántas bebidas carbonatadas y/o azucaradas (refrescos, colas, tónicas, bitter) consume al día?</strong></p>
  <p>
    <label><input type="radio" name="p7" value="1" required> Menos de una al día</label>
    <label><input type="radio" name="p7" value="0"> Más de una</label>
  </p>

  <p><strong>8. ¿Bebe vino? ¿Cuánto consume a la semana?</strong></p>
  <p>
    <label><input type="radio" name="p8" value="1" required> Tres o más vasos por semana</label>
    <label><input type="radio" name="p8" value="0"> Menos de tres a la semana</label>
  </p>

  <p><strong>9. ¿Cuántas raciones de legumbres consume a la semana (una ración o plato equivale a 150 gr)?</strong></p>
  <p>
    <label><input type="radio" name="p9" value="1" required> Tres o más por semana</label>
    <label><input type="radio" name="p9" value="0"> Menos de tres a la semana</label>
  </p>

  <p><strong>10. ¿Cuántas raciones de pescado o mariscos consume a la semana (un plato, pieza o ración equivale a 100-150 gr de pescado ó 4-5 piezas de marisco)?</strong></p>
  <p>
    <label><input type="radio" name="p10" value="1" required> Tres o más por semana</label>
    <label><input type="radio" name="p10" value="0"> Menos de tres a la semana</label>
  </p>

  <p><strong>11. ¿Cuántas veces consume repostería comercial (no casera) como galletas, flanes, dulces o pasteles a la semana?</strong></p>
  <p>
    <label><input type="radio" name="p11" value="1" required> Menos de tres por semana</label>
    <label><input type="radio" name="p11" value="0"> Tres o más a la semana</label>
  </p>

  <p><strong>12. ¿Cuántas veces consume frutos secos a la semana (una ración equivale a 30 gr)?</strong></p>
  <p>
    <label><input type="radio" name="p12" value="1" required> Una o más por semana</label>
    <label><input type="radio" name="p12" value="0"> Menos de una a la semana</label>
  </p>

  <p><strong>13. ¿Consume preferentemente carne de pollo, pavo o conejo en vez de ternera, cerdo, hamburguesas o salchichas (carne de pollo: una pieza o ración equivale a 100-150 gr)?</strong></p>
  <p>
    <label><input type="radio" name="p13" value="1" required> Sí</label>
    <label><input type="radio" name="p13" value="0"> No</label>
  </p>

  <p><strong>14. ¿Cuántas veces a la semana consume los vegetales cocinados, la pasta, el arroz u otros platos aderezados con una salsa de tomate, ajo, cebolla o puerro elaborada a fuego lento con aceite de oliva (sofrito)?</strong></p>
  <p>
    <label><input type="radio" name="p14" value="1" required> Dos o más por semana</label>
    <label><input type="radio" name="p14" value="0"> Menos de dos a la semana</label>
  </p>

  <p>
    <input type="submit" value="Guardar">
    <input type="reset" value="Limpiar">
  </p>

</form>
</body>
</html>