// js/menu.js
// Menu do telemóvel: o botão "Menu" mostra e esconde a navegação.
// A partir de 768px (md), o botão desaparece e o menu fica sempre visível (classe md:block).

const botaoMenu = document.getElementById('menu-botao');
const menu = document.getElementById('menu-principal');
const iconeMenu = document.getElementById('menu-icone');

function abrirMenu() {
  menu.classList.remove('hidden');
  botaoMenu.setAttribute('aria-expanded', 'true');
  iconeMenu.textContent = '✕';
}

function fecharMenu() {
  menu.classList.add('hidden');
  botaoMenu.setAttribute('aria-expanded', 'false');
  iconeMenu.textContent = '☰';
}

// Clicar no botão: se o menu está aberto, fecha; se está fechado, abre
botaoMenu.addEventListener('click', () => {
  if (botaoMenu.getAttribute('aria-expanded') === 'true') {
    fecharMenu();
  } else {
    abrirMenu();
  }
});
