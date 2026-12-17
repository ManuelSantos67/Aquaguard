// js/cursos.js
// Filtros da página Cursos: ao clicar num botão, só ficam visíveis os cursos dessa categoria.

const botoesFiltro = document.querySelectorAll('#filtros button');
const cartoesCursos = document.querySelectorAll('#lista-cursos article');

for (const botao of botoesFiltro) {
  botao.addEventListener('click', () => {
    // O texto do botão é a categoria escolhida (ex.: "DAE")
    const categoria = botao.textContent;

    // 1. Mostrar ou esconder cada cartão
    for (const cartao of cartoesCursos) {
      if (categoria === 'Todos' || cartao.dataset.categoria === categoria) {
        cartao.classList.remove('hidden');
      } else {
        cartao.classList.add('hidden');
      }
    }

    // 2. Pôr todos os botões brancos e o botão clicado azul
    for (const outroBotao of botoesFiltro) {
      outroBotao.classList.remove('bg-marca', 'text-white');
      outroBotao.classList.add('bg-white', 'text-marca');
    }
    botao.classList.remove('bg-white', 'text-marca');
    botao.classList.add('bg-marca', 'text-white');
  });
}
