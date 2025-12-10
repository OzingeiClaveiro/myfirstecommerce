<?php
session_start();

// Garante que só aparece após um pedido
if (!isset($_SESSION['id_usuario'])) {
  header("Location: index.php");
  exit;
}

// Limpa o carrinho da sessão
unset($_SESSION['carrinho_temp']);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Compra Concluída</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card border-0 shadow-sm text-center">
          <div class="card-body p-5">
            <div class="mb-4">
              <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>
            <h2 class="mb-3">Obrigado pela sua compra!</h2>
            <p class="text-muted mb-4">
              O seu pedido foi registado com sucesso. O carrinho foi limpo e em breve entraremos em contacto para confirmar os detalhes da entrega.
            </p>
            <a href="../index.php" class="btn btn-white border btn-lg"><i class="bi bi-box-arrow-left"></i> Voltar A loja</a>
            <a href="https://mail.google.com/mail/u/0/?tab=rm&ogbl" class="btn btn-primary btn-lg"> Ver Fatura <i class="bi bi-file-earmark-pdf-fill"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Script para limpar o carrinho no navegador -->
  <script>
    localStorage.removeItem('carrinho');
  </script>
</body>
</html>
