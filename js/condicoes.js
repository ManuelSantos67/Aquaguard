// js/condicoes.js
// Condições do mar: pede os valores atuais à API Open-Meteo (gratuita, sem registo)
// e escreve-os na secção "Condições do mar agora" da página Praias.

// As praias que se podem escolher: um array de objetos (nome e coordenadas)
const praiasMeteo = [
  { nome: 'Praia do Guincho (Cascais)', latitude: 38.73, longitude: -9.48 },
  { nome: 'Costa da Caparica (Almada)', latitude: 38.64, longitude: -9.25 },
  { nome: 'Praia do Norte (Nazaré)', latitude: 39.61, longitude: -9.09 },
  { nome: 'Praia de Matosinhos', latitude: 41.18, longitude: -8.70 },
  { nome: 'Praia da Rocha (Portimão)', latitude: 37.11, longitude: -8.54 },
];

const escolhaPraia = document.getElementById('praia-meteo');

// Criar um <option> no <select> por cada praia do array
for (const praia of praiasMeteo) {
  const opcao = document.createElement('option');
  opcao.textContent = praia.nome;
  escolhaPraia.append(opcao);
}

// async: a função pode esperar (await) pelas respostas da API sem bloquear a página
async function obterCondicoes() {
  // selectedIndex é a posição da opção escolhida (0, 1, 2...), igual à posição no array
  const praia = praiasMeteo[escolhaPraia.selectedIndex];
  const coordenadas = `?latitude=${praia.latitude}&longitude=${praia.longitude}`;

  // Pedido 1: tempo (temperatura do ar e vento)
  const urlTempo =
    'https://api.open-meteo.com/v1/forecast' + coordenadas +
    '&current=temperature_2m,wind_speed_10m&timezone=Europe%2FLisbon';
  const respostaTempo = await fetch(urlTempo);
  const tempo = await respostaTempo.json();

  // Pedido 2: mar (altura das ondas e temperatura da água)
  const urlMar =
    'https://marine-api.open-meteo.com/v1/marine' + coordenadas +
    '&current=wave_height,sea_surface_temperature&timezone=Europe%2FLisbon';
  const respostaMar = await fetch(urlMar);
  const mar = await respostaMar.json();

  // Escrever os valores na página (os <span> com estes ids)
  document.getElementById('ar').textContent = tempo.current.temperature_2m;
  document.getElementById('vento').textContent = tempo.current.wind_speed_10m;
  document.getElementById('ondas').textContent = mar.current.wave_height;
  document.getElementById('agua').textContent = mar.current.sea_surface_temperature;
  // time vem como "2026-12-14T15:30"; slice(11) fica só com a hora "15:30"
  document.getElementById('hora').textContent = tempo.current.time.slice(11);
}

// Mostrar logo a primeira praia e, depois, sempre que se escolhe outra
obterCondicoes();
escolhaPraia.addEventListener('change', obterCondicoes);
