<form class="pedido" action="https://wa.me/<?= WHATSAPP ?>" method="get">
  <label for="f-produto">Produto</label>
  <select id="f-produto">
    <?php foreach ($produtos as $id => $p): ?><option<?= ($produto_atual ?? '') === $id ? ' selected' : '' ?>><?= e($p['nome']) ?></option><?php endforeach; ?>
    <option>Outro produto</option>
  </select>
  <label for="f-cidade">Cidade e estado</label><input id="f-cidade" autocomplete="address-level2">
  <label for="f-msg">Medida e quantidade</label>
  <textarea id="f-msg" name="text" rows="3" required placeholder="Ex.: 10 unidades de 2,00 × 1,00 m"></textarea>
  <button class="botao">Pedir orçamento no WhatsApp</button>
  <p class="aviso" role="status"></p>
</form>
