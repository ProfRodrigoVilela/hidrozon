<?php
require_once __DIR__ . '/inc/config.php';
$id = $_GET['id'] ?? '';
if (!is_string($id) || !isset($produtos[$id])) { require __DIR__ . '/404.php'; exit; }
$p = $produtos[$id];
$titulo = $p['titulo']; $descricao = $p['descricao']; $caminho = url_produto($id);
$migalhas = ['/' => 'Início', '/produtos-e-servicos' => 'Produtos', $caminho => $p['curto']];
$produto_atual = $id;
require __DIR__ . '/inc/topo.php';
$outros = array_slice(array_filter($produtos, fn($o, $k) => $k !== $id && $o['linha'] === $p['linha'], ARRAY_FILTER_USE_BOTH) + array_filter($produtos, fn($o, $k) => $k !== $id, ARRAY_FILTER_USE_BOTH), 0, 3, true);
?>
<div class="bloco"><div class="caixa">
  <nav class="migalhas" aria-label="Você está em"><a href="/">Início</a> / <a href="/produtos-e-servicos">Produtos</a> / <span aria-current="page"><?= e($p['curto']) ?></span></nav>
  <div class="produto">
    <div>
      <div class="foto grande"><?= figura($id, $p, true) ?></div>
      <?php $mais = array_filter([2, 3, 4], fn($n) => tem_imagem("$id-$n.jpg")); if ($mais): ?>
      <ul class="fotos"><?php foreach ($mais as $n): ?><li><a href="/assets/imagens/<?= "$id-$n" ?>.jpg" target="_blank" aria-label="Ampliar foto <?= $n ?>"><?= figura("$id-$n", $p) ?></a></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </div>
    <div>
      <h1><?= e($p['nome']) ?></h1>
      <?php foreach ($p['texto'] as $t): ?><p><?= e($t) ?></p><?php endforeach; ?>
      <a class="botao" href="<?= e(zap('Olá! Vim pelo site da Hidrozon e quero um orçamento: ' . $p['nome'] . '.')) ?>" target="_blank" rel="noopener">Pedir orçamento no WhatsApp</a>
    </div>
  </div>
</div></div>
<section class="bloco claro"><div class="caixa duas iguais">
  <div>
    <h2>Ficha do produto</h2>
    <table><?php foreach ($p['ficha'] as $k => $v): ?><tr><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
    <tr><th scope="row"><?= $p['linha'] === 'tanques' ? 'Capacidades' : 'Medidas' ?></th><td><?= $p['medidas'] ? implode('<br>', array_map('e', $p['medidas'])) : 'Sob consulta' ?></td></tr></table>
  </div>
  <div><h2>Peça seu orçamento</h2><?php require __DIR__ . '/inc/form-pedido.php'; ?></div>
</div></section>
<section class="bloco"><div class="caixa">
  <h2>Veja também</h2>
  <ul class="produtos"><?php foreach ($outros as $oid => $o): ?>
    <li><div class="foto"><?= figura($oid, $o) ?></div><div><h3><a href="<?= url_produto($oid) ?>"><?= e($o['nome']) ?></a></h3><p><?= e($o['resumo']) ?></p></div></li>
  <?php endforeach; ?></ul>
</div></section>
<?php require __DIR__ . '/inc/rodape.php';
