// js/praias.js
// 1. Pesquisa e filtros das vagas (texto, região e tipo de local)
// 2. No formulário "Publica a tua vaga", o fim da época não pode ser antes do início

// ===== 1. PESQUISA E FILTROS =====
const pesquisa = document.getElementById('pesquisa');
const filtroRegiao = document.getElementById('regiao');
const filtroTipo = document.getElementById('tipo');
const cartoesVagas = document.querySelectorAll('#lista-vagas article');
const semResultados = document.getElementById('sem-resultados');

function filtrarVagas() {
  // toLowerCase() passa para minúsculas, para "Guincho" e "guincho" serem iguais
  const texto = pesquisa.value.toLowerCase();
  let visiveis = 0;

  for (const cartao of cartoesVagas) {
    // Cada condição é true (verdadeira) ou false (falsa).
    // value === '' quer dizer que está escolhida a primeira opção ("Região" ou "Tipo de local"): aceita tudo.
    const temTexto = cartao.textContent.toLowerCase().includes(texto);
    const temRegiao = filtroRegiao.value === '' || cartao.dataset.regiao === filtroRegiao.value;
    const temTipo = filtroTipo.value === '' || cartao.dataset.tipo === filtroTipo.value;

    if (temTexto && temRegiao && temTipo) {
      cartao.classList.remove('hidden');
      visiveis = visiveis + 1;
    } else {
      cartao.classList.add('hidden');
    }
  }

  // Se nenhum cartão ficou visível, mostra a frase "Nenhuma vaga corresponde à pesquisa."
  if (visiveis === 0) {
    semResultados.classList.remove('hidden');
  } else {
    semResultados.classList.add('hidden');
  }
}

// input: corre a cada letra escrita; change: corre quando se escolhe outra opção
pesquisa.addEventListener('input', filtrarVagas);
filtroRegiao.addEventListener('change', filtrarVagas);
filtroTipo.addEventListener('change', filtrarVagas);

// Carregar em Enter na pesquisa enviaria o formulário e recarregava a página.
// preventDefault() impede isso: a pesquisa já acontece enquanto se escreve.
document.getElementById('form-pesquisa').addEventListener('submit', (evento) => {
  evento.preventDefault();
});

// ===== 2. DATAS DA ÉPOCA =====
// Quando se escolhe o início, esse dia passa a ser o mínimo (min) do campo "Fim".
// O browser deixa de aceitar um fim antes do início.
const inicio = document.getElementById('inicio');
const fim = document.getElementById('fim');

inicio.addEventListener('change', () => {
  fim.min = inicio.value;
});
