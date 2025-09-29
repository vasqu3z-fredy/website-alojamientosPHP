<?php require __DIR__.'/partials/header.php'; ?>
<h2>Agregar alojamiento (Admin)</h2>
<?php if (!empty($ok)): ?><p style="color:seagreen;">Alojamiento agregado.</p><?php endif; ?>
<?php if (!empty($error)): ?><p style="color:crimson;"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/?r=admin_add">
  <?php csrf_field(); ?>
  <label>Título <input type="text" name="title" required></label>
  <label>Descripción <textarea name="description" required></textarea></label>
  <label>Precio por noche <input type="number" step="0.01" name="price" required></label>
  <label>Ciudad <input type="text" name="city" required></label>
  <label>Dirección <input type="text" name="address" required></label>
  <label>URL de Imagen (opcional) <input type="url" name="image_url"></label>
  <button>Guardar</button>
</form>
<p class="muted">Nota: El admin no puede eliminar alojamientos.</p>
<?php require __DIR__.'/partials/footer.php'; ?>
