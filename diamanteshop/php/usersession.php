 <?php
session_start(); // <--- INICIA A SESSÃO

require_once("Conexao.php"); // Só precisa da conexão, não do loginUsuario.php

$Empresa = "O Mercado";
$STOCK = 'Em Stock';
$PRATILEIRA = 'Em Pratileira';
$EMER = 'Esgotado';

$PEDIDOPAGO = 'Pago';
$PEDIDOPENDENTE = 'Pendente';
$PEDIDOCANCELADO = 'Cancelado';

if (isset($_SESSION['nomeUser'])) {
    $NomeSessao = $_SESSION['nomeUser'];

    // LISTANDO TODOS OS PRODUTOS
    $listingProducts = $conexao->prepare("SELECT SUM(quantidadeEmStock) AS totalprodutos FROM produtos WHERE EstadoAtual != 'Deletado'");
    $listingProducts->execute();

    // LISTANDO TODAS AS VENDAS E SAIDAS
    $listingSales = $conexao->prepare("SELECT COUNT(idPedido) AS totaldesaidas FROM pedidos WHERE EstatusPedido = 'Pago'");
    $listingSales->execute();

    // PERCENTAGENS DE PEDIDOS
    $listingExanges = $conexao->prepare("SELECT COUNT(idPedido) AS pendentes FROM pedidos WHERE EstatusPedido = 'Pendente'");
    $listingExanges->execute();

    // LISTANDO TODAS AS CATEGORIAS 
    $listingCategories = $conexao->prepare("SELECT idCategoria, nomeCategoria FROM categorias ORDER BY idCategoria ASC");
    $listingCategories->execute();

    // LISTANDO AS SUBCATEGORIAS 
    $listingSubCategories = $conexao->prepare("SELECT idSubCategoria, nomeSubCategoria FROM subcategorias ORDER BY idSubCategoria ASC");
    $listingSubCategories->execute();

    // LISTANDO TODOS OS USUÁRIOS
    $listingUsers = $conexao->prepare("SELECT * FROM usuarios ORDER BY idUsuario ASC");
    $listingUsers->execute();

} else {
    // Se não houver sessão ativa, destrói e redireciona
    session_unset();
    session_destroy();
    header("Location: ../Administracao/loginUsuario.php");
    exit();
}