<?php
$titulo = 'Quem somos: fibra de vidro desde 1987 | Hidrozon';
$descricao = 'A Hidrozon foi fundada em 1987 e fabrica equipamentos em fibra de vidro para laticínios e tratamento de efluentes, em Luziânia, Goiás.';
$caminho = '/quem-somos';
$migalhas = ['/' => 'Início', '/quem-somos' => 'Quem somos'];
require __DIR__ . '/inc/topo.php';
?>
<div class="bloco"><div class="caixa texto">
  <h1>Quem somos</h1>
  <p class="chamada">Fabricamos equipamentos em fibra de vidro para laticínios e tratamento de efluentes, em Luziânia, Goiás.</p>
  <?php if (tem_imagem('historia.jpeg')): ?><img src="/assets/imagens/historia.jpeg" alt="Fábrica da Hidrozon" loading="lazy"><?php endif; ?>
  <dl class="marcos">
    <dt>1987</dt><dd>A Hidrozon é fundada em 15 de maio. No começo, vendia e representava ozonizadores, filtros de carvão ativado e material para tratamento de água.</dd>
    <dt>1990</dt><dd>Em janeiro, vira indústria e começa a fabricar equipamentos para o setor de laticínios. O dono de uma pequena fábrica de queijo pede um tanque em fibra de vidro e leva um caixote de madeira como modelo. O pedido revela um mercado com poucos fornecedores.</dd>
    <dt>1993</dt><dd>A empresa se especializa de vez em equipamentos para laticínios e em tratamento de efluentes. Com sede própria, passa a criar projetos seus, em fibra de vidro, para itens que antes só existiam em aço inox.</dd>
  </dl>
  <h2>O que nos guia</h2>
  <ul><li>Compromisso com o cliente</li><li>Inovação constante</li><li>Qualidade</li><li>Sustentabilidade</li></ul>
  <a class="botao" href="/contato">Falar com a Hidrozon</a>
</div></div>
<?php require __DIR__ . '/inc/rodape.php';
