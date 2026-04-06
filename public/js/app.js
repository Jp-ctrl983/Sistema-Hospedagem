let button_sair = document.getElementById('overlay');
let confirmar = document.getElementById('confirmar');
let cancelar = document.getElementById('cancelar');
let limpar = document.getElementsByClassName('limpar');

function sair() {
    button_sair.classList.add('ativa');
}

confirmar.onclick = function () {
    window.location.href = "/logout";
}

cancelar.onclick = function () {
    button_sair.classList.remove('ativa')
}

limpar.onclick = function () {
    location.reload();
}