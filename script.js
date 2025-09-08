// Aguarda o carregamento completo do DOM antes de executar o código
document.addEventListener('DOMContentLoaded', function() {
    // Seleciona o botão do menu hambúrguer e a navegação principal
    const menuAlternador = document.querySelector('.menu-alternador');
    const navegacaoPrincipal = document.querySelector('.navegacao-principal');

    // Verifica se os elementos existem na página antes de adicionar o evento
    if (menuAlternador && navegacaoPrincipal) {
        // Adiciona um 'ouvinte de evento' para o clique no botão
        menuAlternador.addEventListener('click', function() {
            // Alterna a classe 'ativo' na navegação para mostrá-la ou escondê-la
            navegacaoPrincipal.classList.toggle('ativo');
            // Também alterna a classe no próprio botão, para a animação do hambúrguer
            menuAlternador.classList.toggle('ativo');
        });
    }
});
// Adiciona o código para o botão "Voltar ao Topo"
document.addEventListener('DOMContentLoaded', function() {
    const botaoVoltarTopo = document.querySelector('.voltar-topo');

    // Mostra/esconde o botão com base na rolagem da página
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) { // Mostra o botão após rolar 300px
            botaoVoltarTopo.classList.add('ativo');
        } else {
            botaoVoltarTopo.classList.remove('ativo');
        }
    });

    // Adiciona o evento de clique para rolar suavemente para o topo
    botaoVoltarTopo.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
