
document.addEventListener('DOMContentLoaded', () => {
    // 1. Referências aos Elementos (IDs e Classes em Português)
    const telaCarregamento = document.getElementById('tela-carregamento');
    const conteudoPix = document.getElementById('conteudo-pix');
    const botaoCopiar = document.getElementById('botao-copiar');
    const codigoPixInput = document.getElementById('codigo-pix');
    const elementoTimer = document.getElementById('timer');

    // 2. Simular Tempo de Carregamento (Mostra o QR Code após 2 segundos)
    setTimeout(() => {
        telaCarregamento.style.display = 'none';
        conteudoPix.style.display = 'block';
        iniciarTimer(5 * 60); // Inicia o timer com 5 minutos
    }, 2000); 

    // 3. Funcionalidade de Copiar para a Área de Transferência
    botaoCopiar.addEventListener('click', () => {
        codigoPixInput.select();
        codigoPixInput.setSelectionRange(0, 99999); // Para dispositivos móveis

        try {
            document.execCommand('copy');
            mostrarMensagemCopia('Código PIX copiado!');
        } catch (err) {
            console.error('Falha ao copiar o texto: ', err);
            mostrarMensagemCopia('Erro ao copiar o código.', true);
        }
    });

    // 4. Função para Exibir a Mensagem de Cópia
    function mostrarMensagemCopia(mensagem, isErro = false) {
        let mensagemCopia = document.querySelector('.mensagem-copia');
        if (!mensagemCopia) {
            mensagemCopia = document.createElement('div');
            mensagemCopia.classList.add('mensagem-copia');
            document.body.appendChild(mensagemCopia);
        }
        mensagemCopia.textContent = mensagem;
        if (isErro) {
            mensagemCopia.style.backgroundColor = 'rgba(220, 53, 69, 0.7)'; // Vermelho
        } else {
            mensagemCopia.style.backgroundColor = 'rgba(0, 0, 0, 0.7)'; // Padrão
        }

        mensagemCopia.classList.add('mostrar');
        setTimeout(() => {
            mensagemCopia.classList.remove('mostrar');
        }, 2000); // Mensagem desaparece após 2 segundos
    }


    // 5. Funcionalidade do Timer Regressivo
    function iniciarTimer(duracao) {
        let timer = duracao;
        let minutos, segundos;

        const intervalo = setInterval(() => {
            minutos = parseInt(timer / 60, 10);
            segundos = parseInt(timer % 60, 10);

            minutos = minutos < 10 ? "0" + minutos : minutos;
            segundos = segundos < 10 ? "0" + segundos : segundos;

            elementoTimer.textContent = minutos + ":" + segundos;

            if (--timer < 0) {
                clearInterval(intervalo);
                elementoTimer.textContent = "00:00";
                elementoTimer.style.color = "#888"; 
                mostrarMensagemCopia('Tempo expirado! Gere um novo PIX.', true);
            }
        }, 1000);
    }
});

