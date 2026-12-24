# Site da Hidrozon

Versão atual: **2.3.1**. Site em PHP puro, sem banco de dados, feito para hospedagem com Apache.

## O que editar

- `inc/config.php`: WhatsApp, e-mail, endereço, CNPJ, código do Search Console e o modelo visual (`MODELO`).
- `inc/dados.php`: produtos, medidas, perguntas frequentes e palavras que o chat reconhece.
- `assets/imagens/`: `logo-hidrozon.png`, `historia.jpg`, `compartilhar.jpg` (1200 × 630) e uma foto por produto com o nome do endereço, como `tanque-de-salga.jpg`. Sem foto, o site mostra um desenho.

## Modelos visuais

1. Queijaria (verde)
2. Indústria (azul)
3. Orçamento rápido (amarelo, com formulário na abertura)

## Antes de publicar

- [x] Modelo escolhido: 1, Queijaria
- [x] WhatsApp, e-mail e CEP confirmados pelo cliente
- [x] Logo e fotos reais, recuperadas do site antigo
- [x] História da empresa, conferida com o documento da Hidrozon
- [ ] Fotos próprias de cada prateleira: gorgonzola, reino e edam usam as mesmas fotos do site antigo
- [ ] Material e versões do banheiro químico
- [ ] Nome certo da prateleira "montanhês", escondida em `inc/dados.php`
- [ ] Medidas que faltam e dados da estação elevatória (EEE)

A pasta pública na KingHost é `www`. Suba tudo para ela, incluindo o `.htaccess`. Depois envie `https://hidrozon.com.br/sitemap.xml` no Google Search Console.

## Histórico

- **2.3.1**: figura e texto da estação elevatória sem detalhe técnico, a pedido do cliente; nome do tanque de salga corrigido; medidas mais claras e legenda nas fotos da abertura.
- **2.3.0**: logo oficial, fotos reais, galeria nas páginas de produto, história e missão conforme os documentos da empresa, Instagram e imagem para compartilhamento.
- **2.2.0**: respostas do cliente aplicadas: modelo 1, dois WhatsApps, CEP e estação elevatória de esgoto. Prateleira "montanhês" escondida até confirmar o nome.
- **2.1.0**: catálogo completo com 11 páginas de produto, chat de dúvidas e orçamento, três modelos visuais, guia de prateleiras, história da empresa, sitemap automático e redirecionamento dos endereços antigos.
- **2.0.0**: site refeito, com páginas que faltavam, SEO básico e formulário para o WhatsApp.
- **1.0.0**: versão original.
