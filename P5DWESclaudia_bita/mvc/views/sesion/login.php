<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>

<h1>Salud en Primera Persona</h1>

<?php if (!empty($error)): ?>
  <p><strong><?= htmlspecialchars($error) ?></strong></p>
<?php endif; ?>

<form method="POST" action="index.php?c=login&m=login">
  <fieldset>
    <legend>Iniciar sesión</legend>

    <p><label>Usuario:<br>
      <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
    </label></p>

    <p><label>Contraseña:<br>
      <input type="password" name="password" required>
    </label></p>

    <p>
      <input type="submit" value="Entrar">
     <br> 
      <a href="index.php?c=vistas&m=publico">Ver resultados sin registrarse</a>
    </p>
  </fieldset>
</form>

</body>
</html>