<?php
require "Conexao.php";
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
  header("Location: finalizar.php");
  exit;
}

// Verifica se o carrinho existe
$carrinho = $_SESSION['carrinho_temp'] ?? [];
$idSessao = $_SESSION['id_usuario'];
#var_dump($carrinho);


// Pega o total vindo do carrinho
$total = isset($_POST['total']) ? (float)$_POST['total'] : 0;
$metodo = $_POST['metodo'] ?? '';

// Puxa dados do cliente logado
$stmt = $conexao->prepare("SELECT nomeCliente, email FROM cliente WHERE idCliente = :id_usuario");
$stmt->bindParam(':id_usuario', $idSessao, PDO::PARAM_INT);
$stmt->execute();
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

// Calcula 50%
$valorEntrada = $total * 0.5;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Conclusão da Compra</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- garante responsividade -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-sm py-5">
  <div class="card shadow">
    <div class="card-body p-4">
      <h3 class="mb-4 text-success text-center">Conclusão da Compra</h3>

      <form action="../registar_pedido.php" method="POST">
        <input type="hidden" name="total" value="<?= $total ?>">
        <input type="hidden" name="metodo" value="<?= htmlspecialchars($metodo) ?>">
        
        
        <!-- Dados do cliente -->
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label fw-bold">Nome do Cliente</label>
            <input type="text" class="form-control" 
                   value="<?= htmlspecialchars($cliente['nomeCliente']) ?>" readonly>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-bold">Email da Conta</label>
            <input type="text" class="form-control" 
                   value="<?= htmlspecialchars($cliente['email']) ?>" required>
          </div>
        </div>

        <!-- Valores -->
        <div class="row g-3 mt-2">
          <div class="col-12 col-md-6">
            <label class="form-label fw-bold">Valor Total</label>
            <input type="text" class="form-control" 
                   value="<?= number_format($total, 2, ',', '.') ?> Kz" readonly>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-bold">Entrada (50%)</label>
            <input type="text" class="form-control text-success fw-bold" 
                   value="<?= number_format($valorEntrada, 2, ',', '.') ?> Kz" readonly>
          </div>
        </div>

        <!-- Método de pagamento -->
        <div class="mt-3">
          <label class="form-label fw-bold">Método de Pagamento</label>
          <select class="form-select" id="metodoPagamento" name="pagamento" required>
            <option value="">Selecione...</option>
            <option value="IBAN">IBAN</option>
            <option value="Multicaixa">Multicaixa</option>
          </select>
  <br>  
  <input type="text" id="endereco" name="enderecoEntrega" placeholder="Endereço de entrega" class="form-control" required>
  <br>
  <textarea id="observacoes" placeholder="Observações" class="form-control" required></textarea>
  
        </div>

        <!-- Caixa dinâmica -->
        <div id="infoPagamento" class="row g-2 mt-3" style="display:none;">
          <div class="col-12">
            <label class="form-label fw-bold" id="labelInfo"></label>
          </div>
          <div class="col-12 col-md-9">
            <input type="text" id="valorInfo" class="form-control" readonly>
          </div>
          <div class="col-12 col-md-3 d-grid">
            <button class="btn btn-outline-secondary" type="button" onclick="copiarInfo()">Copiar</button>
          </div>
        </div>

        <!-- Instruções -->
        <div class="alert alert-info mt-4">
          <strong>Instruções:</strong> Efetue o pagamento de 
          <b><?= number_format($valorEntrada, 2, ',', '.') ?> Kz</b> 
          para o IBAN <b>AO06 0000 **** ****</b> ou via <b>Multicaixa Express</b>.  
          Copie a referência ou IBAN e depois clique em <b>Confirmar Pagamento</b>.
        </div>

        <!-- Botões -->
        <div class="d-grid d-md-flex gap-2 mt-4">
          <a href="../index.php" class="btn btn-outline-secondary flex-fill">
            ← Voltar
          </a>
          <button type="submit" name="register" class="btn btn-success flex-fill">
            <i class="bi bi-check-circle"></i> Confirmar Pagamento
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function copiarInfo() {
  const input = document.getElementById("valorInfo");
  input.select();
  input.setSelectionRange(0, 99999); // mobile
  navigator.clipboard.writeText(input.value).then(() => {
    alert("Copiado para a área de transferência!");
  });
}

document.getElementById("metodoPagamento").addEventListener("change", function() {
  const infoDiv   = document.getElementById("infoPagamento");
  const labelInfo = document.getElementById("labelInfo");
  const valorInfo = document.getElementById("valorInfo");

  if (this.value === "IBAN") {
    infoDiv.style.display = "flex";
    labelInfo.textContent = "IBAN da Empresa";
    valorInfo.value = "AO06 0006 0000 5413 9256 3019 4";
  } else if (this.value === "Multicaixa") {
    infoDiv.style.display = "flex";
    labelInfo.textContent = "Número Multicaixa Express";
    valorInfo.value = "923 456 789";
  } else {
    infoDiv.style.display = "none";
    valorInfo.value = "";
  }
});
</script>

</body>
</html>
