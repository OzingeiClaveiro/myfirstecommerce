<?php
session_start();
require_once 'php/Conexao.php';
require_once 'RTL/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// --- Verificação de sessão e dados ---
if (!isset($_SESSION['id_usuario'])) {
    exit("Sessão expirada. Faça login novamente.");
}

if (!isset($_POST['register'])) {
    exit("Ação inválida.");
}

// --- Dados recebidos ---
$carrinho    = $_SESSION['carrinho_temp'] ?? [];
$total       = (float)($_POST['total'] ?? 0);
$metodo      = trim($_POST['metodo'] ?? '');
$endereco    = trim($_POST['enderecoEntrega'] ?? '');
$observacoes = trim($_POST['observacoes'] ?? '');
$idUsuario   = $_SESSION['id_usuario'];

if (empty($carrinho) || empty($metodo)) {
    exit("Dados incompletos.");
}

try {
    // --- Salvar pedido ---
    $stmt = $conexao->prepare("INSERT INTO pedidoscliente 
        (idCliente, dataPedido, metodoPedido, total, EstadoPedido, enderencoEntrega, observacoes)
        VALUES (?, NOW(), ?, ?, 'Pendente', ?, ?)
    ");
    $stmt->execute([$idUsuario, $metodo, $total, $endereco, $observacoes]);
    $idPedido = $conexao->lastInsertId();

    // --- Salvar itens ---
    $stmtItem = $conexao->prepare("
        INSERT INTO itens_pedidos (idPedidos, idProduto, qtdPedida, PrecoProduto)
        VALUES (?, ?, ?, ?)
    ");
    foreach ($carrinho as $item) {
        $stmtItem->execute([
            $idPedido,
            (int)$item['idProduto'],
            (int)$item['qtd'],
            (float)$item['precoProduto']
        ]);
    }

    // --- Limpa carrinho temporário ---
    unset($_SESSION['carrinho_temp']);

    // --- Geração do HTML da fatura ---
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="pt">
    <head>
      <meta charset="UTF-8">
      <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .logo { width: 150px; margin-bottom: 10px; }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        .total { font-weight: bold; }
      </style>
    </head>
    <body>
      <img src="https://interstock.kesug.com/files/logo_empresa.jpeg" class="logo" alt="Logo">
      <h2>Resumo do Pedido #<?= $idPedido ?></h2>
      <p><strong>Nome do Cliente:</strong> <?= htmlspecialchars($_SESSION['nome_usuario']) ?></p>
      <p><strong>Método de Pagamento:</strong> <?= htmlspecialchars($metodo) ?></p>
      <p><strong>Endereço de Entrega:</strong> <?= htmlspecialchars($endereco) ?></p>
      <p><strong>Observações:</strong> <?= $observacoes ? htmlspecialchars($observacoes) : 'Nenhuma' ?></p>

      <table>
        <thead>
          <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php $totalCalculado = 0; ?>
          <?php foreach ($carrinho as $item): ?>
            <?php
              $subtotal = $item['precoProduto'] * $item['qtd'];
              $totalCalculado += $subtotal;
            ?>
            <tr>
              <td><?= htmlspecialchars($item['nomeProduto']) ?></td>
              <td><?= (int)$item['qtd'] ?></td>
              <td><?= number_format($item['precoProduto'], 2) ?> Kz</td>
              <td><?= number_format($subtotal, 2) ?> Kz</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" align="right"><strong>Total:</strong></td>
            <td><strong><?= number_format($totalCalculado, 2) ?> Kz</strong></td>
          </tr>
        </tfoot>
      </table>
    </body>
    </html>
    <?php
    $html = ob_get_clean();

    // --- Gerar PDF ---
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // --- Salvar PDF ---
    $nomeArquivo  = "fatura_pedido_$idPedido.pdf";
    $pastaFaturas = __DIR__ . '/pixs/';
    if (!file_exists($pastaFaturas)) {
        mkdir($pastaFaturas, 0777, true);
    }
    $caminhoPDF = $pastaFaturas . $nomeArquivo;
    file_put_contents($caminhoPDF, $dompdf->output());

// --- Enviar por email ---
require 'email.php';
$clienteNome  = $_SESSION['nome_usuario'];
$clienteEmail = $_SESSION['email_Usuario'];
$sucesso = enviarFaturaPorEmail($clienteEmail, $clienteNome, $idPedido, $caminhoPDF);

if ($sucesso) {
    // Redireciona para página de sucesso
    header("Location: sucesso.php?id=$idPedido");
    exit;
} else {
    echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3 style='color:red;'>❌ Pedido salvo, mas ocorreu um erro ao enviar a fatura por email.</h3>
            <p>Por favor, entre em contacto com o suporte.</p>
            <a href='../index.php' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#6c757d; color:#fff; text-decoration:none; border-radius:5px;'>Voltar à Loja</a>
          </div>";
}


} catch (PDOException $e) {
    exit("Erro ao registrar pedido: " . $e->getMessage());
}
