const input = document.getElementById('imagem');
const area = document.getElementById('baixar');
const nomeArquivo = document.getElementById('nome-arquivo');
const previa = document.getElementById('previa');

const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
const limite = 2 * 1024 * 1024;

function liberarPrevia() {
  if (previa.src && previa.src.startsWith('blob:')) {
    URL.revokeObjectURL(previa.src);
  }
}

function limpar() {
  liberarPrevia();
  input.value = '';
  nomeArquivo.textContent = '';
  previa.removeAttribute('src');
  previa.hidden = true;
  area.classList.remove('com-arquivo');
}

function mostrarArquivo() {
  const arquivo = input.files[0];

  if (!arquivo) {
    limpar();
    return;
  }

  if (!tiposPermitidos.includes(arquivo.type)) {
    alert('Use uma imagem PNG ou JPG.');
    limpar();
    return;
  }

  if (arquivo.size > limite) {
    alert('A imagem deve ter até 2 MB.');
    limpar();
    return;
  }

  liberarPrevia();
  nomeArquivo.textContent = arquivo.name;
  previa.src = URL.createObjectURL(arquivo);
  previa.hidden = false;
  area.classList.add('com-arquivo');
}

input.addEventListener('change', mostrarArquivo);

['dragenter', 'dragover'].forEach(function (evento) {
  area.addEventListener(evento, function (e) {
    e.preventDefault();
    area.classList.add('arrastando');
  });
});

['dragleave', 'drop'].forEach(function (evento) {
  area.addEventListener(evento, function (e) {
    e.preventDefault();
    area.classList.remove('arrastando');
  });
});

area.addEventListener('drop', function (e) {
  if (e.dataTransfer.files.length > 0) {
    input.files = e.dataTransfer.files;
    mostrarArquivo();
  }
});