<?php
http_response_code(404);
$titulo = 'Página não encontrada | Hidrozon';
$descricao = 'Esta página não existe.';
$caminho = '/404'; $noindex = true;
require __DIR__ . '/inc/topo.php';
?>
<div class="bloco"><div class="caixa texto">
  <h1>Página não encontrada</h1>
  <p>O endereço pode ter mudado. Veja os produtos ou chame no WhatsApp.</p>
  <a class="botao" href="/produtos-e-servicos">Ver produtos</a>
</div></div>
<?php require __DIR__ . '/inc/rodape.php';
