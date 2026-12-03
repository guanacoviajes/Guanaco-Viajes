<?php
/** @var list<array> $posts  @var list<array> $filtro  @var bool $hayGeneral  @var ?string $paisSel  @var int $page  @var int $pages */
use App\Repositories\Posts;
use App\Repositories\Settings;
$S = static fn(string $k, string $d = ''): string => Settings::get($k, $d);
$q = static fn(int $p): string => '/blog?' . http_build_query(array_filter(['pais' => $paisSel, 'page' => $p > 1 ? $p : null]));
?>
<?= \App\Core\View::partial('partials/crumbs', ['items' => [['Blog', null]]]) ?>
<section class="pagehead">
  <div class="wrap">
    <div class="kick">Blog</div>
    <h1><?= e($S('blog.titulo', 'Historias de')) ?> <em><?= e($S('blog.enfasis', 'viaje')) ?></em></h1>
    <?php if (($filtro || $hayGeneral) && ($posts || $paisSel)): ?>
    <div class="chips2" role="navigation" aria-label="Filtrar por país">
      <a class="chip<?= $paisSel === null ? ' on' : '' ?>" href="/blog"<?= $paisSel === null ? ' aria-current="true"' : '' ?>>Todos</a>
      <?php if ($hayGeneral): ?><a class="chip<?= $paisSel === 'general' ? ' on' : '' ?>" href="/blog?pais=general"<?= $paisSel === 'general' ? ' aria-current="true"' : '' ?>><?= e(Posts::generalLabel()) ?></a><?php endif; ?>
      <?php foreach ($filtro as $f): ?>
      <a class="chip<?= $paisSel === $f['slug'] ? ' on' : '' ?>" href="/blog?pais=<?= e($f['slug']) ?>"<?= $paisSel === $f['slug'] ? ' aria-current="true"' : '' ?>><?= e($f['nombre']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($posts): ?>
    <?= \App\Core\View::partial('partials/post-grid', ['posts' => $posts]) ?>
    <?php if ($page < $pages || $page > 1): ?>
    <div class="mas">
      <?php if ($page < $pages): ?><a class="btn b2" href="<?= e($q($page + 1)) ?>" data-mas>Más artículos</a><?php endif; ?>
      <?php if ($page > 1): ?><a class="mas-volver" href="<?= e($q(1)) ?>">← Volver a los primeros artículos</a><?php endif; ?>
    </div>
    <p class="sr-only" role="status" aria-live="polite" data-mas-live></p>
    <?php endif; ?>
    <?php else: ?>
    <div class="empty">
      <p class="t"><?= e($S('blog.vacio.titulo', 'Todavía no hay historias por aquí.')) ?></p>
      <p class="s"><?= e($S('blog.vacio.texto', 'Estamos preparando los primeros artículos. Mientras tanto, cuéntanos tu idea de viaje.')) ?></p>
      <a class="btn b1" href="/presupuesto">Comienza tu aventura</a>
    </div>
    <?php endif; ?>
  </div>
</section>
