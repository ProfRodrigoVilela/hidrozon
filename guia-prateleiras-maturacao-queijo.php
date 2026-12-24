<?php
$titulo = 'Como escolher a prateleira para maturação de queijo | Hidrozon';
$descricao = 'Veja o que medir na câmara e como o formato e o peso do queijo mudam a escolha da prateleira de maturação. Com tabela de modelos por tipo de queijo.';
$caminho = '/guia-prateleiras-maturacao-queijo';
$migalhas = ['/' => 'Início', $caminho => 'Guia de prateleiras'];
require __DIR__ . '/inc/topo.php';
?>
<article class="bloco"><div class="caixa texto">
  <h1>Como escolher a prateleira para maturação de queijo</h1>
  <p class="chamada">Três coisas definem a prateleira certa: o formato do queijo, o peso das peças e o tamanho da câmara.</p>
  <h2>1. Comece pelo formato do queijo</h2>
  <p>Queijo em bloco, como mussarela e prato, fica bem em superfície plana. Queijo esférico, como o do reino, precisa de um modelo próprio, senão rola e pode deformar. Já o gorgonzola pede ar circulando em volta da peça.</p>
  <h2>2. Some o peso por prateleira</h2>
  <p>Multiplique o peso de uma peça pela quantidade que vai em cada prateleira. Dez parmesões de 8 kg, por exemplo, já são 80 kg. Informe esse número no orçamento.</p>
  <h2>3. Meça a câmara por dentro</h2>
  <p>Anote comprimento, largura e altura internos, a posição da porta e do evaporador. Desconte o corredor para circular e virar os queijos.</p>
  <h2>Modelos por tipo de queijo</h2>
  <div class="rola" tabindex="0" role="region" aria-label="Tabela de modelos"><table>
    <thead><tr><th scope="col">Queijo</th><th scope="col">Indicação</th><th scope="col">Medidas de linha</th></tr></thead>
    <tbody><?php foreach ($produtos as $id => $p): if ($p['linha'] !== 'prateleiras') continue; ?>
    <tr><th scope="row"><a href="<?= url_produto($id) ?>"><?= e($p['curto']) ?></a></th><td><?= e($p['resumo']) ?></td><td><?= $p['medidas'] ? implode('<br>', array_map('e', $p['medidas'])) : 'Sob consulta' ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <h2>Por que fibra de vidro</h2>
  <p>O material não enferruja, aguenta umidade e sal, e tem superfície lisa para lavar. Antes de comprar, confirme com o seu serviço de inspeção (SIM, SIE ou SIF) as exigências para os equipamentos da sua queijaria.</p>
  <h2>O que mandar para receber o orçamento</h2>
  <ul><li>Tipo de queijo e peso da peça</li><li>Quantas peças você matura por vez</li><li>Medidas internas da câmara</li><li>Cidade e estado, para calcular o frete</li></ul>
  <a class="botao" href="<?= e(zap('Olá! Li o guia no site da Hidrozon e quero um orçamento de prateleiras.')) ?>" target="_blank" rel="noopener">Enviar meus dados no WhatsApp</a>
</div></article>
<?php require __DIR__ . '/inc/rodape.php';
