<?php
$titulo = 'Hidrozon | Prateleiras para queijo, tanques e ETE em fibra';
$descricao = 'Fabricante de prateleiras para maturação de queijo, tanques de salga, estações de tratamento de efluentes e banheiros químicos em fibra de vidro.';
$caminho = '/';
require __DIR__ . '/inc/topo.php';
$m = modelo();
?>
<section class="abertura">
  <div class="caixa">
    <div class="fala">
      <h1><?= [1 => 'Prateleiras e tanques de fibra de vidro para laticínios', 2 => 'Equipamentos em fibra de vidro para laticínios e indústrias', 3 => 'Peça seu orçamento de equipamentos em fibra de vidro'][$m] ?></h1>
      <p>Fabricamos prateleiras de maturação, tanques de salga, estações de tratamento, elevatórias de esgoto e banheiros químicos. Empresa fundada em 1987, com atendimento em todo o Brasil.</p>
      <?php if ($m !== 3): ?>
      <p class="acoes"><a class="botao" href="<?= e(zap()) ?>" target="_blank" rel="noopener">Pedir orçamento no WhatsApp</a> <a class="link" href="/produtos-e-servicos">Ver produtos</a></p>
      <?php else: ?>
      <div class="cena"><?= desenho('roda') ?></div>
      <?php endif; ?>
    </div>
    <?php if ($m === 1): ?><div class="mosaico">
      <?php foreach (['tanque-de-salga' => 'Tanque de salga', 'prateleira-queijo-parmesao' => 'Prateleira de maturação', 'estacao-de-tratamento-de-efluentes' => 'Estação de tratamento'] as $id => $rotulo): ?><a href="<?= url_produto($id) ?>"><?= figura($id, $produtos[$id], $id === 'tanque-de-salga') ?><span><?= $rotulo ?></span></a><?php endforeach; ?></div>
    <?php elseif ($m === 2): ?><div class="trio">
      <?php foreach (['prateleira-queijo-mussarela' => 'Prateleiras', 'tanque-de-salga' => 'Tanques de salga', 'estacao-de-tratamento-de-efluentes' => 'Tratamento de efluentes'] as $id => $rotulo): ?>
      <a href="<?= $id === 'prateleira-queijo-mussarela' ? '/produtos-e-servicos#prateleiras' : url_produto($id) ?>"><?= figura($id, $produtos[$id], true) ?><span><?= $rotulo ?></span></a>
      <?php endforeach; ?></div>
    <?php else: require __DIR__ . '/inc/form-pedido.php'; endif; ?>
  </div>
</section>
<div class="bloco"><div class="caixa"><?php require __DIR__ . '/inc/catalogo.php'; ?></div></div>
<section class="bloco cor">
  <div class="caixa duas">
    <h2>Desde 1987, e no setor de laticínios desde 1990</h2>
    <div><p>O primeiro tanque de queijo em fibra de vidro nasceu do pedido de uma pequena fábrica, que usava um caixote de madeira. Dali em diante, a Hidrozon passou a fazer projetos próprios para laticínios.</p>
    <p><a class="link" href="/quem-somos">Conhecer a história</a></p></div>
  </div>
</section>
<section class="bloco">
  <div class="caixa duas">
    <h2>Dúvidas frequentes</h2>
    <div class="perguntas"><?php foreach ($perguntas as $q): ?><details><summary><?= e($q['p']) ?></summary><p><?= e($q['r']) ?></p></details><?php endforeach; ?></div>
  </div>
</section>
<?php require __DIR__ . '/inc/rodape.php';
