<div class="catalogo">
<?php foreach ($linhas as $chave => $nome_linha): $itens = array_filter($produtos, fn($p) => $p['linha'] === $chave); ?>
<section class="linha n<?= count($itens) ?>" id="<?= $chave ?>">
  <h2><?= $nome_linha ?></h2>
  <ul class="produtos">
  <?php foreach ($itens as $id => $p): ?>
    <li>
      <div class="foto"><?= figura($id, $p) ?></div>
      <div>
        <h3><a href="<?= url_produto($id) ?>"><?= e($p['nome']) ?></a></h3>
        <p><?= e($p['resumo']) ?></p>
        <?php if ($p['medidas']): ?><p class="medida"><?= count($p['medidas']) > 1 ? ($p['linha'] === 'tanques' ? 'Capacidade' : 'Medidas') . ': de ' . e($p['medidas'][0]) . ' até ' . e(end($p['medidas'])) : 'Medida: ' . e($p['medidas'][0]) ?></p><?php endif; ?>
      </div>
    </li>
  <?php endforeach; ?>
  </ul>
</section>
<?php endforeach; ?>
</div>
