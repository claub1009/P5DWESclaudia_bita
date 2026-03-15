<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Panel administrador</title></head>
<body>

<h1>Panel de administrador</h1>
<nav>
  <a href="index.php?c=vistas&m=seleccionar">Rellenar cuestionarios</a> |
  <a href="index.php?c=login&m=logout">Cerrar sesión</a>
</nav>

<?php if (isset($_GET['msj'])): ?>
  <?php
  $mensajes = [
      'guardado'=> 'Usuario guardado correctamente.',
      'eliminado'=> 'Usuario eliminado correctamente.',
      'participante_creado' => 'Participante creado correctamente.',
  ];
  ?>
  <p><?= $mensajes[$_GET['msj']] ?? '' ?></p>
<?php endif; ?>

<br>

<!--GESTIÓN DE USUARIOS-->
<h2>Usuarios <a href="index.php?c=usuario&m=form">[+ Añadir]</a></h2>

<table border="1">
  <tr><th>ID</th><th>Usuario</th><th>Roles</th><th>Acciones</th></tr>
  <?php foreach ($usuarios as $u): ?>
  <tr>
    <td><?= $u['id_user'] ?></td>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= htmlspecialchars($u['rol'] ?? '') ?></td>
    <td>
      <a href="index.php?c=usuario&m=form&id=<?= $u['id_user'] ?>">Editar</a>
      <?php if ($u['id_user'] != $_SESSION['id_user']):?>
        | <a href="index.php?c=usuario&m=eliminar&id=<?= $u['id_user'] ?>"
             onclick="return confirm('¿Eliminar el usuario <?= $u['username'] ?>?')">Eliminar</a>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<br>

<!--GESTIÓN DE PARTICIPANTES -->
<h2>Participantes <a href="index.php?c=usuario&m=crearParticipante">[+ Añadir]</a></h2>

<table border="1">
  <tr><th>Código</th><th>Centro</th><th>Familia profesional</th><th>Edad</th><th>Sexo</th><th></th></tr>
  <?php foreach ($participantes as $p): ?>
  <tr>
    <td><?= $p['cod_participante'] ?></td>
    <td><?= htmlspecialchars($p['centro_educativo']) ?></td>
    <td><?= htmlspecialchars($p['familia_profesional']) ?></td>
    <td><?= $p['edad'] ?></td>
    <td><?= htmlspecialchars($p['sexo']) ?></td>
    <td><a href="index.php?c=vistas&m=resultados&cod=<?= $p['cod_participante'] ?>">Ver datos</a></td>
  </tr>
  <?php endforeach; ?>
</table>

<br>

<!--API-->
<h2>Consulta de datos</h2>

<form method="GET" action="index.php">
  <input type="hidden" name="c" value="vistas">
  <input type="hidden" name="m" value="admin">
  <input type="hidden" name="api" value="1">
  <p>
    <label>Código participante (opcional):
      <input type="number" name="cod" min="10001"
             value="<?= htmlspecialchars($_GET['cod'] ?? '') ?>">
    </label>
  </p>
  <p>
    <label>Formulario:
      <select name="tipo">
        <option value="">Todos</option>
        <option value="actividad"      <?= ($_GET['tipo'] ?? '') === 'actividad'      ? 'selected' : '' ?>>Actividad física</option>
        <option value="dietamed"       <?= ($_GET['tipo'] ?? '') === 'dietamed'       ? 'selected' : '' ?>>Dieta mediterránea</option>
        <option value="antropometrico" <?= ($_GET['tipo'] ?? '') === 'antropometrico' ? 'selected' : '' ?>>Antropométrico</option>
        <option value="suenio"         <?= ($_GET['tipo'] ?? '') === 'suenio'         ? 'selected' : '' ?>>Sueño</option>
      </select>
    </label>
  </p>
  <p><input type="submit" value="Consultar"></p>
</form>

<?php if ($apiResultado !== null): ?>
  <h3>Resultado</h3>
  <pre><?= json_encode($apiResultado) ?></pre>
<?php endif; ?>

</body>
</html>