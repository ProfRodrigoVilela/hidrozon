<?php
$titulo = 'Quem somos: fibra de vidro desde 1987 | Hidrozon';
$descricao = 'A Hidrozon foi fundada em 1987 e fabrica equipamentos em fibra de vidro para laticínios e tratamento de efluentes, em Luziânia, Goiás.';
$caminho = '/quem-somos';
$migalhas = ['/' => 'Início', '/quem-somos' => 'Quem somos'];
require __DIR__ . '/inc/topo.php';
?>
<div class="bloco"><div class="caixa texto">
  <h1>Quem somos</h1>
  <p class="chamada">Fabricamos equipamentos em fibra de vidro para laticínios e tratamento de efluentes, em Goiás.</p>
  <?php if (tem_imagem('historia.jpg')): ?><img src="/assets/imagens/historia.jpg" alt="Montagem de uma prateleira de maturação na fábrica da Hidrozon" width="720" height="952" loading="lazy"><?php endif; ?>
  <dl class="marcos">
    <dt>1987</dt><dd>A Hidrozon é fundada. No começo, vendia e representava ozonizadores, filtros de carvão ativado e material para tratamento de água.</dd>
    <dt>1990</dt><dd>Vira indústria e começa a fabricar equipamentos para o setor de laticínios. A produção mudava conforme o pedido de cada cliente, até que o dono de uma pequena fábrica de queijo pediu um tanque em fibra de vidro e levou um caixote de madeira como modelo. O pedido mostrou um mercado com poucos fornecedores.</dd>
    <dt>1993</dt><dd>A empresa se especializa em equipamentos para laticínios e em tratamento de efluentes. Passa a criar projetos próprios em fibra de vidro para itens que antes eram feitos em aço inox.</dd>
  </dl>
  <h2>Missão</h2>
  <p>Desenvolver, produzir e vender produtos e serviços para a indústria de laticínios, com tecnologia adequada, qualidade e preço justo, respeitando as pessoas, a sociedade e o ambiente.</p>
  <h2>Valores</h2>
  <ul><li>Compromisso com o cliente</li><li>Inovação e adaptabilidade</li><li>Qualidade técnica</li><li>Ética e transparência</li></ul>
  <a class="botao" href="/contato">Falar com a Hidrozon</a>
</div></div>
<?php require __DIR__ . '/inc/rodape.php';
