<?php
$titulo = 'Contato e orçamento | Hidrozon em Luziânia, GO';
$descricao = 'Fale com a Hidrozon em Luziânia, GO. Orçamento de prateleiras para queijo, tanques de salga e ETE pelo WhatsApp (61) 99878-6021.';
$caminho = '/contato';
$migalhas = ['/' => 'Início', '/contato' => 'Contato'];
require __DIR__ . '/inc/topo.php';
?>
<div class="bloco"><div class="caixa duas iguais">
  <div class="texto">
    <h1>Contato</h1>
    <p class="chamada">Preencha o pedido e o WhatsApp abre com a mensagem pronta. É só enviar.</p>
    <h2>WhatsApp</h2><p><a href="<?= e(zap()) ?>" target="_blank" rel="noopener"><?= TELEFONE ?></a><?php if (WHATSAPP2): ?><br><a href="<?= e(zap('Olá! Vim pelo site da Hidrozon.', WHATSAPP2)) ?>" target="_blank" rel="noopener"><?= TELEFONE2 ?></a><?php endif; ?></p>
    <h2>E-mail</h2><p><a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></p>
    <h2>Endereço</h2><p><?= e(ENDERECO) ?>, <?= e(CIDADE) ?>, <?= e(UF) ?><?= CEP ? ', CEP ' . e(CEP) : '' ?></p>
    <p><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(ENDERECO . ', ' . CIDADE . ' - ' . UF) ?>" target="_blank" rel="noopener">Abrir no Google Maps</a></p>
  </div>
  <?php require __DIR__ . '/inc/form-pedido.php'; ?>
</div></div>
<?php require __DIR__ . '/inc/rodape.php';
