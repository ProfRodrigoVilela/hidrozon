<?php
$titulo = 'Produtos em fibra de vidro para laticínios e indústrias | Hidrozon';
$descricao = 'Catálogo Hidrozon: prateleiras para maturação de queijo, tanques de salga, estações de tratamento de efluentes e banheiros químicos em fibra de vidro.';
$caminho = '/produtos-e-servicos';
$migalhas = ['/' => 'Início', '/produtos-e-servicos' => 'Produtos'];
require __DIR__ . '/inc/topo.php';
?>
<div class="bloco"><div class="caixa">
  <h1>Produtos em fibra de vidro</h1>
  <p class="chamada">Escolha o produto para ver medidas e pedir orçamento.</p>
  <?php require __DIR__ . '/inc/catalogo.php'; ?>
</div></div>
<?php require __DIR__ . '/inc/rodape.php';
