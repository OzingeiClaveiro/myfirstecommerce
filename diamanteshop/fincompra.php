<?php
session_start();
include 'php/Conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
  header("Location: finalizar.php");
  exit;
}

// Verifica se o carrinho existe
$carrinho = $_SESSION['carrinho_temp'] ?? [];

if (empty($carrinho)) {
  ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card border-0 shadow-sm text-center">
          <div class="card-body p-5">
            <div class="mb-4">
              <img src="files/carrinho-vazio.png" alt="" height="60px">
            </div>
            <h2 class="mb-3">Seu Carrinho Está Vazinho!</h2>
            <p class="text-muted mb-4">
  Nenhum Produto foi adicionado, adicione algum produto para prosseguir com a compra!
          </p>
            <a href="index.php" class="btn btn-warning btn-lg">← Voltar à Loja</a>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
exit;
}

// Calcula total
$total = 0;
foreach ($carrinho as $item) {
  $total += $item['precoProduto'] * $item['qtd'];
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Resumo da Compra</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <form method="POST" action="registar_pedido.php" class="row g-4">

      <!-- Resumo da Compra -->
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0">Resumo da Compra</h5>
          </div>
          <div class="card-body p-4">
            <div class="table-responsive">
              <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($carrinho as $item): ?>
                  <tr>
                    <td><?php echo (int)$item['idProduto']; ?></td>
                    <td><?php echo htmlspecialchars($item['nomeProduto']); ?></td>
                    <td><?php echo number_format($item['precoProduto'], 2); ?> Kz</td>
                    <td><?php echo (int)$item['qtd']; ?></td>
                    <td><?php echo number_format($item['precoProduto'] * $item['qtd'], 2); ?> Kz</td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th><?php echo number_format($total, 2); ?> Kz</th>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>



      <!-- Dados ocultos -->
      <input type="hidden" name="carrinho_json" value='<?php echo json_encode($carrinho); ?>'>
      <input type="hidden" name="total" value="<?php echo $total; ?>">


  <input type="text" id="endereco" placeholder="Endereço de entrega" class="form-control">
  <textarea id="observacoes" placeholder="Observações" class="form-control"></textarea>
  
     <!-- Botões -->
<div class="col-12">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
        <a href="index.php" class="btn btn-outline-secondary w-100">← Voltar ao Carrinho</a>
        <div class="d-flex flex-column flex-md-row gap-3 w-100">

          <button type="button" class="btn btn-success w-100" onclick="enviarWhatsApp()">
            <i class="bi bi-whatsapp"></i> Conversar Pelo WhatsApp
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
</form>

     <!-- Botões -->
  <div class="col-12">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
          <form action="php/checkout.php" method="post">
  <input type="hidden" name="total" value="<?= $total ?>">
  <button type="submit" name="metodo" value="Pagar na Entrega" class="btn btn-warning w-100">
      <i class="bi bi-envelope-at-fill"></i> Pagar na Entrega
    </button> 
  </form>

          </div>
        </div>
    </div>
    </div>
  </div>


  </div>
  <script>
function enviarWhatsApp() {
  // Número da empresa (formato internacional, sem + ou espaços)
  const numeroEmpresa = "244921452476"; // <-- substitua pelo número real

  // Dados do carrinho vindos do PHP
  const carrinho = <?php echo json_encode($carrinho); ?>;
  const total = "<?php echo number_format($total, 2); ?> Kz";

  // Monta a mensagem
  let mensagem = "🛒 *Resumo do Pedido* %0A%0A";
  carrinho.forEach(item => {
    mensagem += `• ${item.nomeProduto} (x${item.qtd}) - ${item.precoProduto} Kz cada%0A`;
  });
  mensagem += `%0A*Total:* ${total}%0A%0A`;

  // Endereço e observações (se preenchidos)
  const endereco = document.getElementById("endereco").value;
  const observacoes = document.getElementById("observacoes").value;

  if (endereco) {
    mensagem += `📍 *Endereço de Entrega:* ${endereco}%0A`;
  }
  if (observacoes) {
    mensagem += `📝 *Observações:* ${observacoes}%0A`;
  }

  mensagem += "%0A👉 Quero confirmar este pedido.";

  // Abre o WhatsApp
  const url = `https://wa.me/${numeroEmpresa}?text=${mensagem}`;
  window.open(url, "_blank");
}
</script>

</body>
</html>