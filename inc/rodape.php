<?php
$dados_chat = ['zap' => WHATSAPP, 'telefone' => TELEFONE, 'produtos' => [], 'perguntas' => array_values(array_filter($perguntas, fn($q) => $q['chaves'] !== ''))];
foreach ($produtos as $id => $p) {
    $dados_chat['produtos'][] = ['nome' => $p['nome'], 'curto' => $p['curto'], 'linha' => $p['linha'], 'resumo' => $p['resumo'], 'medidas' => $p['medidas'], 'chaves' => $p['chaves'], 'url' => url_produto($id)];
}
?>
</main>
<footer class="rodape">
  <div class="caixa">
    <div>
      <strong>Hidrozon</strong>
      <p>Equipamentos em fibra de vidro desde 1987.</p>
      <?php if (CNPJ): ?><p>CNPJ <?= e(CNPJ) ?></p><?php endif; ?>
    </div>
    <address>
      <a href="<?= e(zap()) ?>" target="_blank" rel="noopener">WhatsApp <?= TELEFONE ?></a>
      <?php if (WHATSAPP2): ?><a href="<?= e(zap('Olá! Vim pelo site da Hidrozon.', WHATSAPP2)) ?>" target="_blank" rel="noopener">WhatsApp <?= TELEFONE2 ?></a><?php endif; ?>
      <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a>
      <?php if (INSTAGRAM): ?><a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
      <p><?= e(ENDERECO) ?><br><?= e(CIDADE . ', ' . UF . (CEP ? ', CEP ' . CEP : '')) ?></p>
    </address>
    <nav aria-label="Produtos">
      <a href="/produtos-e-servicos#prateleiras">Prateleiras para queijo</a>
      <a href="/produtos/tanque-de-salga">Tanque de salga</a>
      <a href="/produtos/estacao-de-tratamento-de-efluentes">Estação de tratamento de efluentes</a>
      <a href="/produtos/estacao-elevatoria-de-esgoto">Estação elevatória de esgoto</a>
      <a href="/produtos/banheiro-quimico">Banheiro químico</a>
    </nav>
    <p class="direitos">© <?= date('Y') ?> Hidrozon. Todos os direitos reservados. <span>Versão <?= VERSAO ?></span></p>
  </div>
</footer>
<div class="flutuantes">
  <button type="button" id="abre-chat" aria-expanded="false" aria-controls="chat">Dúvidas e orçamento</button>
  <a class="zap" href="<?= e(zap()) ?>" target="_blank" rel="noopener">WhatsApp</a>
</div>
<section id="chat" class="chat" aria-label="Chat de dúvidas e orçamento" hidden>
  <header><div><strong>Hidrozon</strong><span>Atendimento automático</span></div><button type="button" id="fecha-chat">Fechar</button></header>
  <div id="conversa" role="log" aria-live="polite" tabindex="0" aria-label="Conversa"></div>
  <div id="opcoes"></div>
  <form id="form-chat"><label class="so-leitor" for="texto-chat">Sua mensagem</label><input id="texto-chat" autocomplete="off" maxlength="300" placeholder="Escreva sua dúvida"><button>Enviar</button></form>
</section>
<script type="application/json" id="dados-chat"><?= json_encode($dados_chat, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<script src="/assets/js/script.js?v=<?= VERSAO ?>" defer></script>
<script src="/assets/js/chat.js?v=<?= VERSAO ?>" defer></script>
</body>
</html>
