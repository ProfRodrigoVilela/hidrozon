const botaoMenu = document.querySelector('.abre-menu');
const menu = document.getElementById('menu');
botaoMenu.addEventListener('click', () => {
  botaoMenu.setAttribute('aria-expanded', menu.classList.toggle('aberto'));
});

/* Formulário de pedido: monta a mensagem e abre o WhatsApp do cliente */
document.querySelectorAll('.pedido').forEach((form) => form.addEventListener('submit', (ev) => {
  ev.preventDefault();
  const v = (id) => form.querySelector('#' + id).value.trim();
  const linhas = ['Olá! Vim pelo site da Hidrozon e quero um orçamento.', 'Produto: ' + v('f-produto')];
  if (v('f-cidade')) linhas.push('Cidade: ' + v('f-cidade'));
  linhas.push('Pedido: ' + v('f-msg'));
  const url = form.action + '?text=' + encodeURIComponent(linhas.join('\n'));
  const janela = window.open(url, '_blank');
  if (janela) { janela.opener = null; return; }
  /* Navegador bloqueou a janela: mostra o link para a pessoa tocar */
  const link = Object.assign(document.createElement('a'), { href: url, target: '_blank', rel: 'noopener', textContent: 'Toque aqui para abrir o WhatsApp' });
  form.querySelector('.aviso').replaceChildren(link);
}));
