const DELIMITADOR = "|";

function salvarEIrParaDetalhes(elementoProduto) {

  // COLETANDO INFORMAÇÔES DO PRODUTO

  const nomeElemento = elementoProduto.querySelector(".Produtos-texto");
  const nome = nomeElemento ? nomeElemento.textContent.trim() : "Nome Desconhecido";

  const precoElemento = elementoProduto.querySelector(".Produtos-texto-preço");
  const preco = precoElemento ? precoElemento.textContent.replace("R$", "").trim() : "0.00";

  const imgElemento = elementoProduto.querySelector(".Produtos-img");
  const urlImagem = imgElemento ? imgElemento.src.trim() : "img/default.png";

  const descElemento = elementoProduto.querySelector(".Produtos-descricao");
  const descricao = descElemento ? descElemento.textContent.trim() : "Sem descrição.";

  // SALVANDO E ENVIANDO PARA OUTRO SITE

  const dadosDelimitados = `${nome}${DELIMITADOR}${preco}${DELIMITADOR}${urlImagem}${DELIMITADOR}${descricao}`;

  localStorage.setItem("dadosDoBone", dadosDelimitados);

  window.location.href = "/pages/produto.html"; 
}

function carregarProduto() {
  const boneSalvoString = localStorage.getItem("dadosDoBone");

  if (boneSalvoString) {
    const dadosArray = boneSalvoString.split(DELIMITADOR);

    const nome = dadosArray[0];
    const preco = dadosArray[1];
    const urlImagem = dadosArray[2];
    const descricao = dadosArray[3];

    document.getElementById("nome-produto").textContent = nome;
    document.getElementById("imagem-produto").src = urlImagem;
    document.getElementById("preco-produto").textContent = `R$ ${preco}`;
    document.getElementById("descricao-produto").textContent = descricao;
  } else {
    document.getElementById("nome-produto").textContent = "Nenhum produto selecionado.";
  }

}

