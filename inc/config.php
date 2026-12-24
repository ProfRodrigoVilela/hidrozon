<?php
/* Hidrozon — dados do site em um lugar só. Edite aqui. */
const VERSAO   = '2.1.0';

/* Modelo visual: 1 = Queijaria, 2 = Indústria, 3 = Orçamento rápido.
   Depois que o cliente escolher, basta trocar este número. */
const MODELO   = 1;

const SITE_URL = 'https://hidrozon.com.br';
const WHATSAPP = '5561998786021';       // só números, com 55 e DDD. CONFIRMAR COM O CLIENTE
const TELEFONE = '(61) 99878-6021';
const EMAIL    = 'atendimento@hidrozon.com.br';
const ENDERECO = 'Avenida Dona Sara Kubitschek, Galpão Quadra 25, Parque JK';
const CIDADE   = 'Luziânia';
const UF       = 'GO';
const CEP      = '';                    // havia dois CEPs diferentes publicados. Confirmar.
const CNPJ     = '';
const GOOGLE_VERIFICACAO = '';          // código da meta tag do Search Console

require __DIR__ . '/dados.php';
require __DIR__ . '/desenhos.php';

/* No servidor de testes, HZ_MODELO troca o modelo sem editar o arquivo. */
function modelo(): int { return (int) (getenv('HZ_MODELO') ?: MODELO); }
function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
function zap(string $msg = 'Olá! Vim pelo site da Hidrozon e quero um orçamento.'): string {
    return 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode($msg);
}
function tem_imagem(string $arq): bool { return is_file(__DIR__ . '/../assets/imagens/' . $arq); }
function url_produto(string $id): string { return '/produtos/' . $id; }
function figura(string $id, array $p, bool $carregar_ja = false): string {
    if (tem_imagem($id . '.jpg')) {
        return '<img src="/assets/imagens/' . $id . '.jpg" alt="' . e($p['nome']) . ' em fibra de vidro da Hidrozon" width="800" height="520"'
            . ($carregar_ja ? ' fetchpriority="high"' : ' loading="lazy"') . '>';
    }
    return desenho($p['desenho']);
}
