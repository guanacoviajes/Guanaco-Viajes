<?php
/**
 * Ficha de un viaje en grupo.
 * @var array $d  salida (departures + pais)  @var array{lugares:list<array>,incluye:list<string>,no_incluye:list<string>,condiciones:list<array>,faqs:list<array>} $c
 */
use App\Core\Text;
use App\Services\CountryContent;

$meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$t = $d['fecha_inicio'] ? strtotime((string) $d['fecha_inicio']) : false;
$cuando = $t ? ucfirst($meses[(int) date('n', $t) - 1]) . ' ' . date('Y', $t) : '';
$rango = Text::rangeEs($d['fecha_inicio'], $d['fecha_fin']);
$q = '/contacto?salida=' . rawurlencode((string) $d['slug']);
$reservar = $q . '&motivo=reserva#formulario';
$duda = $q . '&motivo=duda#formulario';
$hechos = array_filter([
    'Fechas'           => $rango,
    'Duración'         => (string) $d['duracion'],
    'Grupo'            => (string) $d['plazas_texto'],
    'Salida y regreso' => (string) $d['lugar_salida'],
    'Ritmo'            => (string) $d['ritmo'],
    'Precio desde'     => (string) $d['precio_desde'],
], static fn(string $v): bool => $v !== '');
$tieneCuerpo = trim((string) $d['intro']) !== '' || $c['lugares'] || $c['incluye'] || $c['no_incluye'] || $c['condiciones'] || $c['faqs'];
?>
<?= \App\Core\View::partial('partials/crumbs', ['items' => [['Viajes en grupo', '/viajes-en-grupo'], [(string) $d['titulo'], null]]]) ?>
<header class="phero">
  <?= $d['foto'] !== '' ? img($d['foto'], (string) $d['foto_alt'], ['pos' => (string) ($d['foto_pos'] ?: '50% 50%'), 'eager' => true, 'sizes' => '(max-width: 820px) 100vw@h300, 100vw']) : '' ?>
  <div class="blk">
    <div class="kick">Viaje en grupo<?= $cuando !== '' ? ' · ' . e($cuando) : '' ?></div>
    <h1><?= e($d['titulo']) ?></h1>
    <?php if (trim((string) $d['descripcion']) !== ''): ?><p><?= e($d['descripcion']) ?></p><?php endif; ?>
  </div>
</header>

<?php if ($hechos): ?>
<div class="gx-facts" style="--n:<?= count($hechos) ?>"><div class="wrap">
  <?php foreach ($hechos as $k => $v): ?>
  <div class="f"><small><?= e($k) ?></small><b><?= e($v) ?></b></div>
  <?php endforeach; ?>
</div></div>
<?php endif; ?>

<div class="wrap gx<?= $tieneCuerpo ? '' : ' gx-solo' ?>">
  <div class="gx-main">
    <p class="gx-back"><a href="/viajes-en-grupo">← Todos los viajes en grupo</a></p>

    <?php if (trim((string) $d['intro']) !== ''): ?>
    <section aria-labelledby="gx-viaje">
      <h2 id="gx-viaje">El viaje</h2>
      <div class="lead"><?= Text::render((string) $d['intro']) ?></div>
    </section>
    <?php endif; ?>

    <?php if ($c['lugares']): ?>
    <section aria-labelledby="gx-ver">
      <h2 id="gx-ver">Lo que vamos a ver</h2>
      <div class="gx-places">
        <?php foreach ($c['lugares'] as $l): ?>
        <figure>
          <?php if ($l['foto'] !== ''): ?><?= img($l['foto'], $l['nombre'] . ', ' . $d['titulo'], ['sizes' => '(max-width: 1000px) 100vw, 40vw']) ?><?php endif; ?>
          <figcaption><h3><?= e($l['nombre']) ?></h3><?php if ($l['descripcion'] !== ''): ?><p><?= e($l['descripcion']) ?></p><?php endif; ?></figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($c['incluye'] || $c['no_incluye']): ?>
    <section aria-labelledby="gx-inc">
      <h2 id="gx-inc">Qué incluye</h2>
      <div class="gx-inc<?= ($c['incluye'] && $c['no_incluye']) ? '' : ' uno' ?>">
        <?php if ($c['incluye']): ?><div class="si"><h3>Incluido</h3><ul><?php foreach ($c['incluye'] as $l): ?><li><?= e($l) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <?php if ($c['no_incluye']): ?><div class="no"><h3>No incluido</h3><ul><?php foreach ($c['no_incluye'] as $l): ?><li><?= e($l) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($c['condiciones']): ?>
    <section class="gx-cond" aria-labelledby="gx-cond">
      <h2 id="gx-cond">Precio y condiciones</h2>
      <dl>
        <?php foreach ($c['condiciones'] as $r): ?>
        <div class="r"><dt><?= e($r['etiqueta']) ?></dt><dd><?= e($r['texto']) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </section>
    <?php endif; ?>

    <?php if ($c['faqs']): ?>
    <section aria-labelledby="gx-faq">
      <h2 id="gx-faq">Preguntas frecuentes</h2>
      <div class="faq">
        <?php foreach ($c['faqs'] as $f): ?>
        <details><summary><?= e($f['pregunta']) ?></summary><div class="faq-a"><?php foreach (CountryContent::paragraphs($f['respuesta']) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div></details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
  </div>

  <aside class="gx-side" aria-label="Reserva de plaza">
    <?php if ($d['precio_desde'] !== ''): ?>
    <div class="gp">Desde</div><div class="gpr"><?= e($d['precio_desde']) ?></div><div class="gpn">por persona</div>
    <?php endif; ?>
    <ul>
      <?php if ($rango !== ''): ?><li><span>Salida</span><b><?= e($rango) ?></b></li><?php endif; ?>
      <?php if ($d['plazas_texto'] !== ''): ?><li><span>Grupo</span><b><?= e($d['plazas_texto']) ?></b></li><?php endif; ?>
      <?php if ($d['plazas_estado'] !== ''): ?><li><span>Plazas</span><b><?= e($d['plazas_estado']) ?></b></li><?php endif; ?>
    </ul>
    <a class="btn b1" href="<?= e($reservar) ?>">Quiero reservar mi plaza</a>
    <a class="btn b2" href="<?= e($duda) ?>">Tengo una duda</a>
    <p class="aviso">Sin compromiso: primero hablamos y resolvemos tus dudas.</p>
  </aside>
</div>

<section class="gx-fin">
  <div class="wrap">
    <h2>¿Te apuntas a <?= e($d['titulo']) ?>?</h2>
    <a class="btn" href="<?= e($reservar) ?>">Quiero reservar mi plaza</a>
  </div>
</section>

<div class="gx-bar">
  <div><?php if ($d['precio_desde'] !== ''): ?>Desde<b><?= e($d['precio_desde']) ?></b><?php else: ?><b><?= e($d['titulo']) ?></b><?php endif; ?></div>
  <a class="btn b1" href="<?= e($reservar) ?>">Reservar mi plaza</a>
</div>
