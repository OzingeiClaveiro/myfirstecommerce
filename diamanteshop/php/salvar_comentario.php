<?php
session_start();
require_once 'conexao.php'; // seu arquivo de conexão PDO

// Verifica se o usuário está logado
if (!isset($_SESSION['idUsuario'])) {
    http_response_code(401); // Não autorizado
    echo "Você precisa estar logado para comentar.";
    exit;
}

// Pega o id do usuário logado da sessão
$idUsuario = $_SESSION['idUsuario'];

// Recebe os dados enviados pelo formulário (método POST)
$idProduto  = $_POST['idProduto']  ?? null;
$comentario = $_POST['comentario'] ?? null;
$avaliacao  = $_POST['avaliacao']  ?? null;

// Verifica se todos os campos obrigatórios foram preenchidos
if (empty($idProduto) || empty($comentario) || empty($avaliacao)) {
    http_response_code(400); // Requisição inválida
    echo "Preencha todos os campos.";
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO comentarios (idProduto, idUsuario, comentario, avaliacao, dataComentario)
        VALUES (:idProduto, :idUsuario, :comentario, :avaliacao, NOW()) 
    ");

    $stmt->execute([
        ':idProduto'  => $idProduto,
        ':idUsuario'  => $idUsuario,
        ':comentario' => $comentario,
        ':avaliacao'  => $avaliacao
    ]);

    echo "Comentário salvo com sucesso!";

} catch (PDOException $e) {
    http_response_code(500); // Erro no servidor
    echo "Erro ao salvar comentário: " . $e->getMessage();
}
