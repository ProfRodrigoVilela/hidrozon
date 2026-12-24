<?php
/* Hidrozon — dados do site em um lugar só. Edite aqui. */
const VERSAO   = '2.3.1';

/* Modelo visual: 1 = Queijaria, 2 = Indústria, 3 = Orçamento rápido.
   O cliente escolheu o modelo 1 em 24/12/2026. */
const MODELO   = 1;

const SITE_URL = 'https://hidrozon.com.br';
const WHATSAPP = '5561998786021';       // recebe os orçamentos. Só números, com 55 e DDD
const TELEFONE = '(61) 99878-6021';
const WHATSAPP2 = '5561996251110';      // segundo contato. Deixe vazio para esconder
const TELEFONE2 = '(61) 99625-1110';
const EMAIL    = 'atendimento@hidrozon.com.br';
const ENDERECO = 'Avenida Dona Sara Kubitschek, Galpão Quadra 25, Parque JK';
const CIDADE   = 'Luziânia';
const UF       = 'GO';
const CEP      = '72815-450';
const INSTAGRAM = 'https://www.instagram.com/hidrozonluzgo';
const CNPJ     = '';
const GOOGLE_VERIFICACAO = '';          // código da meta tag do Search Console

require __DIR__ . '/dados.php';
require __DIR__ . '/desenhos.php';

/* No servidor de testes, HZ_MODELO troca o modelo sem editar o arquivo. */
function modelo(): int { return (int) (getenv('HZ_MODELO') ?: MODELO); }
function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
function zap(string $msg = 'Olá! Vim pelo site da Hidrozon e quero um orçamento.', string $numero = WHATSAPP): string {
    return 'https://wa.me/' . $numero . '?text=' . rawurlencode($msg);
}
function tem_imagem(string $arq): bool { return is_file(__DIR__ . '/../assets/imagens/' . $arq); }
function url_produto(string $id): string { return '/produtos/' . $id; }
function figura(string $id, array $p, bool $carregar_ja = false): string {
    if (tem_imagem($id . '.jpg')) {
        [$l, $h] = getimagesize(__DIR__ . '/../assets/imagens/' . $id . '.jpg');
        return '<img src="/assets/imagens/' . $id . '.jpg" alt="' . e($p['nome']) . ' da Hidrozon" width="' . $l . '" height="' . $h . '"'
            . ($carregar_ja ? ' fetchpriority="high"' : ' loading="lazy"') . '>';
    }
    return desenho($p['desenho']);
}
