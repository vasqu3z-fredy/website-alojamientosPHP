<?php require __DIR__.'/partials/header.php'; ?>
<h2>Mi cuenta</h2>
<p class="muted">Alojamientos guardados</p>

<?php if (!$my): ?>
<p>No has agregado alojamientos todavía.</p>
<?php else: ?>
  <div class="cards">
  <?php foreach ($my as $a): ?>
    <article class="card">
      <?php if ($a['image_url']): ?>
        <img src="<?= e($a['image_url']) ?>" alt="<?= e($a['title']) ?>">
      <?php endif; ?>
      <h3><?= e($a['title']) ?></h3>
      <p><?= e($a['description']) ?></p>
      <p><strong>$<?= e(number_format((float)$a['price_per_night'], 2)) ?></strong> / noche</p>
      <form class="inline" method="post" action="/?r=account_remove">
        <?php csrf_field(); ?>
        <input type="hidden" name="lodging_id" value="<?= (int)$a['id'] ?>">
        <button>Quitar de mi cuenta</button>
      </form>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__.'/partials/footer.php'; ?>
