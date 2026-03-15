<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Crear o editar usuario</title></head>
<body>

<h1><?= $usuario ? 'Editar usuario' : 'Crear usuario' ?></h1>
<p><a href="index.php?c=vistas&m=admin">Volver</a></p>

<?php foreach ($errores as $e): ?>
  <p><strong><?= htmlspecialchars($e) ?></strong></p>
<?php endforeach; ?>

<form method="POST" action="index.php?c=usuario&m=form<?= $usuario ? '&id=' . $usuario['id_user'] : '' ?>">
  <fieldset>
    <legend><?= $usuario ? 'Editar' : 'Nuevo' ?> usuario</legend>

    <p><label>Nombre de usuario:<br>
      <input type="text" name="username" maxlength="20" required
             value="<?= htmlspecialchars($_POST['username'] ?? $usuario['username'] ?? '') ?>">
    </label></p>

    <p><label><?= $usuario ? 'Nueva contraseña' : 'Contraseña' ?>:<br>
      <input type="password" name="password" <?= $usuario ? '' : 'required' ?>>
    </label></p>

    <?php foreach ($roles as $r): ?>
    <p><label>
    <input type="radio" name="rol" value="<?= $r['id_rol'] ?>"
    <?= $r['rolname'] === $rolUsuario ? 'checked' : '' ?>>
    <?= htmlspecialchars($r['rolname']) ?>
    </label></p>
    <?php endforeach; ?>

    <p><input type="submit" value="Guardar"></p>
  </fieldset>
</form>
</body>
</html>