let carrinho = [];

// Carregar carrinho do localStorage
window.addEventListener('load', () => {
  try {
    const salvo = localStorage.getItem('carrinho');
    if (salvo) carrinho = JSON.parse(salvo) || [];
  } catch (e) {
    carrinho = [];
  }
  renderCarrinho();
});

function salvarCarrinho() {
  localStorage.setItem('carrinho', JSON.stringify(carrinho));
}

function addCarrinho(idProduto, nomeProduto, precoProduto, qtd = 1) {
  idProduto = parseInt(idProduto);
  precoProduto = parseFloat(precoProduto);
  qtd = parseInt(qtd);
 
  if (!idProduto || !nomeProduto || isNaN(precoProduto) || isNaN(qtd) || qtd <= 0) return;

  const existente = carrinho.find(p => p.idProduto === idProduto);
  if (existente) {
    existente.qtd += qtd;
  } else {
    carrinho.push({ idProduto, nomeProduto, precoProduto, qtd });
  }

  salvarCarrinho();
  renderCarrinho();
}

function removerItem(idProduto) {
  carrinho = carrinho.filter(p => p.idProduto !== idProduto);
  salvarCarrinho();
  renderCarrinho();
}

function diminuirQtd(idProduto) {
  const item = carrinho.find(p => p.idProduto === idProduto);
  if (!item) return;

  item.qtd--;
  if (item.qtd <= 0) {
    removerItem(idProduto);
  } else {
    salvarCarrinho();
    renderCarrinho();
  }
}

function esvaziarCarrinho() {
  carrinho = [];
  salvarCarrinho();
  renderCarrinho();

  // Também limpa no back-end
  const form = document.getElementById('formFinalizar');
  document.getElementById('carrinho_json').value = JSON.stringify(carrinho);
  document.getElementById('acao').value = 'esvaziar';
  form.submit();
}

function calcularTotal() {
  return carrinho.reduce((total, item) => total + item.precoProduto * item.qtd, 0).toFixed(2);
}

function renderCarrinho() {
  const ul = document.getElementById('carrinhoItens');
  const totalSpan = document.getElementById('carrinhoTotal');
  if (!ul || !totalSpan) return;

  ul.innerHTML = '';

  if (carrinho.length === 0) {
    ul.innerHTML = '<li class="list-group-item text-muted text-center">Seu carrinho está vazio.</li>';
    totalSpan.textContent = '0.00 Kz';
    return;
  }

  carrinho.forEach(item => {
    const li = document.createElement('li');
    li.className = 'list-group-item d-flex justify-content-between align-items-center';

    li.innerHTML = `
      <div><strong>${item.nomeProduto}</strong> x${item.qtd}</div>
      <div class="d-flex align-items-center gap-2">
        <span>${(item.precoProduto * item.qtd).toFixed(2)} Kz</span>
        <button class="btn btn-sm btn-outline-secondary" onclick="diminuirQtd(${item.idProduto})"><i class="bi bi-dash"></i></button>
        <button class="btn btn-sm btn-outline-danger" onclick="removerItem(${item.idProduto})"><i class="bi bi-trash"></i></button>
      </div>
    `;
    ul.appendChild(li);
  });

  totalSpan.textContent = calcularTotal() + ' Kz';
}

function finalizarCompra() {
  document.getElementById('carrinho_json').value = JSON.stringify(carrinho);
  document.getElementById('acao').value = 'finalizar';
}


/////////////////////////////////
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.star-rating').forEach((ratingDiv) => {
    const stars = ratingDiv.querySelectorAll('i');
    const hiddenInput = ratingDiv.parentElement.querySelector('input[name="classificacao"]');
    
    stars.forEach(star => {
      star.addEventListener('click', () => {
        const value = parseInt(star.dataset.value);
        hiddenInput.value = ["Muito Mau","Mau","Bom","Muito Bom","Excelente"][value-1];

        // Atualiza visual das estrelas
        stars.forEach((s, index) => {
          s.classList.toggle('bi-star-fill', index < value);
          s.classList.toggle('bi-star', index >= value);
        });
      });
    });
  });
});

