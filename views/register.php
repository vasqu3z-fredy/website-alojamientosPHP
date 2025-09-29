<?php require __DIR__.'/partials/header.php'; ?>
<h2>Crear cuenta</h2>
<?php if (!empty($error)): ?><p style="color:crimson;"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/?r=register">
  <?php csrf_field(); ?>
  <label>Nombre <input type="text" name="name" required></label>
  <label>Email <input type="email" name="email" required></label>
  <label>Contraseña <input type="password" name="password" required minlength="6"></label>
  <button>Registrarme</button>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
