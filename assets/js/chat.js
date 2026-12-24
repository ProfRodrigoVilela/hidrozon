/* Chat automático: tira dúvidas com base no catálogo e monta o orçamento.
   Não usa serviço externo nem grava nada no servidor. O pedido só sai quando a pessoa envia no WhatsApp. */
(() => {
  const D = JSON.parse(document.getElementById('dados-chat').textContent);
  const $ = (id) => document.getElementById(id);
  const caixa = $('chat'), conversa = $('conversa'), opcoes = $('opcoes'), campo = $('texto-chat'), abre = $('abre-chat');
  const limpo = (t) => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  const tem = (texto, chaves) => new RegExp('\\b(' + chaves + ')\\b').test(limpo(texto));
  const zap = (msg) => 'https://wa.me/' + D.zap + '?text=' + encodeURIComponent(msg);
  const INICIO = ['Fazer orçamento', 'Ver medidas', 'Entrega', 'Falar com a equipe'];

  let e = { falas: [], ops: [], passo: null, pedido: {} };
  try { e = JSON.parse(sessionStorage.getItem('hz-chat')) || e; } catch { /* segue sem memória */ }
  const guarda = () => { try { sessionStorage.setItem('hz-chat', JSON.stringify(e)); } catch { /* idem */ } };

  function desenha(f) {
    const el = document.createElement(f.url ? 'a' : 'p');
    el.textContent = f.t;
    if (f.eu) el.className = 'eu';
    if (f.url) {
      el.href = f.url;
      if (f.url.startsWith('https:')) { el.className = 'botao'; el.target = '_blank'; el.rel = 'noopener'; }
    }
    conversa.append(el);
    conversa.scrollTop = conversa.scrollHeight;
  }
  function diz(t, extra = {}) { const f = { t, ...extra }; e.falas.push(f); desenha(f); }
  function mostra(lista) {
    e.ops = lista;
    opcoes.replaceChildren(...lista.map((t) => {
      const b = document.createElement('button');
      b.type = 'button'; b.textContent = t;
      b.addEventListener('click', () => recebe(t));
      return b;
    }));
    conversa.scrollTop = conversa.scrollHeight;
  }

  const achaProduto = (t) => D.produtos.find((p) => limpo(p.curto) === limpo(t) || limpo(p.nome) === limpo(t)) || maisParecido(t);
  /* Vale a palavra mais específica: "estação elevatória" ganha de "estação" */
  function maisParecido(t) {
    let melhor, tamanho = 0;
    for (const p of D.produtos) {
      const m = limpo(t).match(new RegExp('\\b(' + p.chaves + ')\\b'));
      if (m && m[1].length > tamanho) { melhor = p; tamanho = m[1].length; }
    }
    return melhor;
  }
  const nomes = () => D.produtos.map((p) => p.curto);

  /* ---- Orçamento, um passo por vez ---- */
  const passos = {
    produto: () => { diz('Qual produto você precisa?'); mostra([...nomes(), 'Outro produto']); },
    medida: () => {
      const p = D.produtos.find((x) => x.nome === e.pedido.produto);
      diz(p && p.linha === 'tanques' ? 'Qual capacidade?' : 'Qual medida?');
      mostra([...((p && p.medidas) || []), 'Outra medida', 'Ainda não sei']);
    },
    quantidade: () => { diz('Quantas unidades?'); mostra(['1', '2 a 5', '6 a 10', 'Mais de 10']); },
    cidade: () => { diz('Para qual cidade e estado?'); mostra([]); campo.focus(); },
    nome: () => { diz('Qual é o seu nome?'); mostra(['Prefiro não dizer']); },
  };
  const ordem = ['produto', 'medida', 'quantidade', 'cidade', 'nome'];
  function avanca() {
    e.passo = ordem.find((k) => !(k in e.pedido)) || null;
    if (e.passo) return passos[e.passo]();
    const p = e.pedido;
    const linhas = ['Produto: ' + p.produto, 'Medida: ' + p.medida, 'Quantidade: ' + p.quantidade, 'Cidade: ' + p.cidade];
    if (p.nome !== 'Prefiro não dizer') linhas.push('Nome: ' + p.nome);
    diz('Pronto, seu pedido ficou assim:\n' + linhas.join('\n'));
    diz('Enviar pedido no WhatsApp', { url: zap('Olá! Vim pelo site da Hidrozon e quero um orçamento.\n' + linhas.join('\n')) });
    diz('A equipe da Hidrozon recebe a mensagem e responde com o valor por lá.');
    e.pedido = {};
    mostra(['Novo orçamento', 'Tirar uma dúvida']);
  }
  function orcamento(produto) { e.pedido = produto ? { produto: produto.nome } : {}; avanca(); }

  /* ---- Dúvidas ---- */
  function sobre(p) {
    diz(p.nome + '. ' + p.resumo + (p.medidas.length ? '\n' + (p.linha === 'tanques' ? 'Capacidades: ' : 'Medidas: ') + p.medidas.join('; ') + '.' : '\nMedidas sob consulta.'));
    diz('Abrir a página do produto', { url: p.url });
    e.ultimo = p.nome;
    mostra(['Pedir orçamento deste', 'Ver outro produto', 'Falar com a equipe']);
  }
  function equipe(pergunta) {
    diz('Você fala direto com a equipe pelo WhatsApp ' + D.telefone + '.');
    diz('Abrir o WhatsApp', { url: zap(pergunta ? 'Olá! Vim pelo site da Hidrozon. Minha dúvida: ' + pergunta : 'Olá! Vim pelo site da Hidrozon e quero tirar uma dúvida.') });
    mostra(INICIO.slice(0, 3));
  }
  function duvida(t) {
    if (/^(oi|ola|bom dia|boa tarde|boa noite)\b[\s!.,]*$/.test(limpo(t))) { diz('Olá! Como posso ajudar?'); mostra(INICIO); return true; }
    if (tem(t, 'atendente|humano|pessoa|equipe|vendedor|whatsapp|telefone|contato')) { equipe(); return true; }
    const p = achaProduto(t);
    if (tem(t, 'orcamentos?|precos?|valor|valores|custam?|quanto|comprar|cotacao')) {
      if (tem(t, 'quanto|precos?|valor|valores|custam?')) diz('O valor depende da medida e da quantidade. Vou montar seu pedido, e a equipe responde com o preço.');
      orcamento(p); return true;
    }
    const q = D.perguntas.find((x) => tem(t, x.chaves));
    if (q) { diz(q.r); mostra(INICIO); return true; }
    if (p) { sobre(p); return true; }
    if (tem(t, 'medidas?|tamanhos?|modelos?|produtos?|prateleiras?|queijos?|catalogo')) { diz('Escolha o produto para ver as medidas:'); mostra(nomes()); return true; }
    return false;
  }

  function recebe(texto) {
    const t = texto.trim();
    if (!t) return;
    diz(t, { eu: true });
    trata(t);
    guarda();
  }
  function trata(t) {
    if (tem(t, 'cancelar|voltar|recomecar') || t === 'Tirar uma dúvida') { e.passo = null; e.pedido = {}; diz('Certo. Escreva sua dúvida ou escolha uma opção.'); return mostra(INICIO); }
    if (t === 'Fazer orçamento' || t === 'Novo orçamento') return orcamento();
    if (t === 'Pedir orçamento deste') return orcamento(D.produtos.find((p) => p.nome === e.ultimo));
    if (t === 'Ver medidas' || t === 'Ver outro produto') { e.passo = null; diz('Escolha o produto para ver as medidas:'); return mostra(nomes()); }
    if (t === 'Falar com a equipe') { e.passo = null; return equipe(); }
    if (e.passo) {
      /* No meio do pedido, uma pergunta é respondida e o pedido continua de onde parou */
      const q = t.endsWith('?') && D.perguntas.find((x) => tem(t, x.chaves));
      if (q) { diz(q.r); return passos[e.passo](); }
      if (t.endsWith('?')) { diz('Essa a equipe responde melhor. Vamos terminar o pedido, e você pergunta no WhatsApp.'); return passos[e.passo](); }
      if (e.passo === 'medida' && t === 'Outra medida') { diz('Escreva a medida que você precisa.'); return mostra([]); }
      if (e.passo === 'produto') { const p = achaProduto(t); e.pedido.produto = p ? p.nome : t; } else e.pedido[e.passo] = t;
      return avanca();
    }
    if (duvida(t)) return;
    diz('Não tenho essa resposta aqui, mas a equipe pode ajudar.');
    equipe(t);
  }

  function abrir() {
    caixa.hidden = false; abre.setAttribute('aria-expanded', 'true');
    if (!e.falas.length) { diz('Olá! Sou o atendimento automático da Hidrozon. Tiro dúvidas sobre os produtos e monto seu pedido de orçamento.'); mostra(INICIO); guarda(); }
    conversa.scrollTop = conversa.scrollHeight;
    campo.focus({ preventScroll: true });
  }
  function fechar() { caixa.hidden = true; abre.setAttribute('aria-expanded', 'false'); abre.focus(); }
  abre.addEventListener('click', () => (caixa.hidden ? abrir() : fechar()));
  $('fecha-chat').addEventListener('click', fechar);
  caixa.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') fechar(); });
  $('form-chat').addEventListener('submit', (ev) => { ev.preventDefault(); recebe(campo.value); campo.value = ''; });
  e.falas.forEach(desenha); mostra(e.ops);
})();
