<?php
/* Cada página define: $titulo, $descricao, $caminho e, se precisar, $noindex, $migalhas e $tipo_pagina */
require_once __DIR__ . '/config.php';
$canonica = SITE_URL . $caminho;
$menu = ['/' => 'Início', '/produtos-e-servicos' => 'Produtos', '/quem-somos' => 'Quem somos', '/guia-prateleiras-maturacao-queijo' => 'Guia', '/contato' => 'Contato'];
$fontes = [1 => ['archivo'], 2 => ['barlow-condensed-700', 'figtree'], 3 => ['figtree']][modelo()];
$esquema = [array_filter([
    '@type' => 'LocalBusiness', '@id' => SITE_URL . '/#empresa',
    'name' => 'Hidrozon Indústria e Comércio', 'url' => SITE_URL . '/', 'telephone' => WHATSAPP2 ? ['+' . WHATSAPP, '+' . WHATSAPP2] : '+' . WHATSAPP, 'email' => EMAIL,
    'description' => 'Fabricante de equipamentos em fibra de vidro para laticínios, tratamento de efluentes e banheiros químicos.',
    'foundingDate' => '1987',
    'sameAs' => INSTAGRAM ? [INSTAGRAM] : '',
    'image' => tem_imagem('compartilhar.jpg') ? SITE_URL . '/assets/imagens/compartilhar.jpg' : '',
    'address' => array_filter(['@type' => 'PostalAddress', 'streetAddress' => ENDERECO, 'addressLocality' => CIDADE, 'addressRegion' => UF, 'postalCode' => CEP, 'addressCountry' => 'BR']),
    'areaServed' => ['@type' => 'Country', 'name' => 'Brasil'],
    'logo' => tem_imagem('logo-hidrozon.png') ? SITE_URL . '/assets/imagens/logo-hidrozon.png' : '',
])];
if (!empty($migalhas)) {
    $itens = []; $n = 1;
    foreach ($migalhas as $url => $nome) $itens[] = ['@type' => 'ListItem', 'position' => $n++, 'name' => $nome, 'item' => SITE_URL . $url];
    $esquema[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $itens];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<?php if (!empty($noindex)): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e($canonica) ?>">
<?php endif; ?>
<?php if (GOOGLE_VERIFICACAO): ?>
<meta name="google-site-verification" content="<?= e(GOOGLE_VERIFICACAO) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="Hidrozon">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($descricao) ?>">
<meta property="og:url" content="<?= e($canonica) ?>">
<?php if (tem_imagem('compartilhar.jpg')): ?>
<meta property="og:image" content="<?= SITE_URL ?>/assets/imagens/compartilhar.jpg">
<?php endif; ?>
<link rel="icon" href="/assets/imagens/favicon.svg" type="image/svg+xml">
<?php foreach ($fontes as $f): ?>
<link rel="preload" href="/assets/fontes/<?= $f ?>.woff2" as="font" type="font/woff2" crossorigin>
<?php endforeach; ?>
<link rel="stylesheet" href="/assets/css/estilo.css?v=<?= VERSAO ?>">
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $esquema], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body class="m<?= modelo() ?>">
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<header class="topo">
  <div class="caixa">
    <a class="marca" href="/" aria-label="Hidrozon, página inicial">
      <?php if (tem_imagem('logo-hidrozon.png')): ?><img src="/assets/imagens/logo-hidrozon.png" alt="Hidrozon, investimento que transforma" width="513" height="147"><?php else: ?>Hidrozon<?php endif; ?>
    </a>
    <button class="abre-menu" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" aria-label="Principal">
      <?php foreach ($menu as $url => $nome): ?>
      <a href="<?= $url ?>"<?= $url === $caminho ? ' aria-current="page"' : '' ?>><?= $nome ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="conteudo">
