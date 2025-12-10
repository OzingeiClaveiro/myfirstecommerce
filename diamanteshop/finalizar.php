<?php
session_start();
require_once 'php/Conexao.php';

$carrinho_json = $_POST['carrinho_json'] ?? '';
$carrinho = !empty($carrinho_json) ? json_decode($carrinho_json, true) : [];
$acao = $_POST['acao'] ?? '';

// Se a ação for esvaziar carrinho
if ($acao === 'esvaziar') {
    unset($_SESSION['carrinho_temp']);
    header("Location: ../index.php");
    exit;
}

// Se o usuário já está logado
if (isset($_SESSION['id_usuario'])) {
    if (!empty($carrinho)) {
        $_SESSION['carrinho_temp'] = $carrinho;
    }
    header("Location: fincompra.php");
    exit;
} else {
    // Usuário não logado → guarda o carrinho antes de redirecionar
    if (!empty($carrinho)) {
        $_SESSION['carrinho_temp'] = $carrinho;
    }
    header("Location: login.php");
    exit;
}

// Se o usuário está tentando logar (fluxo alternativo)
if (isset($_POST['IniciarSessao'])) {
    $nomeUsuario = $_POST['NomeDeUsuario'];
    $SenhaUsuario = $_POST['SenhaDeUsuario'];

    try {
        $verificarUsuario = $conexao->prepare("SELECT * FROM cliente WHERE nomeCliente = :NomeDeUsuario OR email = :NomeDeUsuario");
        $verificarUsuario->bindParam(':NomeDeUsuario', $nomeUsuario);
        $verificarUsuario->execute();
        $usuario = $verificarUsuario->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($SenhaUsuario, $usuario['senha'])) {
            $_SESSION['id_usuario'] = $usuario['idCliente'];
            $_SESSION['nome_usuario'] = $usuario['nomeCliente'];
            $_SESSION['email_Usuario'] = $usuario['email'];

            // Armazena o carrinho na sessão
            if (!empty($carrinho)) {
                $_SESSION['carrinho_temp'] = $carrinho;
            }

            header("Location: fincompra.php");
            exit;
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href = 'finalizar.php';</script>";
            exit;
        }
    } catch (PDOException $e) {
        die("Erro ao validar: " . $e->getMessage());
    }
}
?>
