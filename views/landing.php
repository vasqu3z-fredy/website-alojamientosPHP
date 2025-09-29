<?php require __DIR__.'/partials/header.php'; ?>
<h2>Explora alojamientos</h2>
<p class="muted">Selecciona tus favoritos para guardarlos en tu cuenta.</p>

<div class="cards">
<?php foreach ($lodgings as $a): ?>
  <article class="card">
    <?php if ($a['image_url']): ?>
      <img src="<?= e($a['image_url']) ?>" alt="<?= e($a['title']) ?>">
    <?php endif; ?>
    <h3><?= e($a['title']) ?></h3>
    <p><?= e($a['description']) ?></p>
    <p><strong>$<?= e(number_format((float)$a['price_per_night'], 2)) ?></strong> / noche</p>
    <?php if ($user): ?>
      <form class="inline" method="post" action="/?r=account_add">
        <?php csrf_field(); ?>
        <input type="hidden" name="lodging_id" value="<?= (int)$a['id'] ?>">
        <button>Agregar a mi cuenta</button>
      </form>
    <?php else: ?>
      <p class="muted">Inicia sesión para guardar.</p>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
