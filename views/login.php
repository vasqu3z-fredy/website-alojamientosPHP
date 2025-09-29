<?php require __DIR__.'/partials/header.php'; ?>
<h2>Iniciar sesión</h2>
<?php if (!empty($error)): ?><p style="color:crimson;"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/?r=login">
  <?php csrf_field(); ?>
  <label>Email <input type="email" name="email" required></label>
  <label>Contraseña <input type="password" name="password" required></label>
  <button>Entrar</button>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
