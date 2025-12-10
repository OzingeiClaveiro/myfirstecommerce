<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>SAGE - Sobre Produto</title>
    <link rel="stylesheet" href="../../Elementos/css/bootstrap/vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../Elementos/css/bootstrap/css/sb-admin-2.min.css">
    <link rel="stylesheet" href="../../Elementos/css/info.css">
    <link rel="shortcut icon" href="../../Elementos/img/SAGE.jpg" type="image/x-icon">
    <link rel="stylesheet" href="../../Elementos/css/assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../Elementos/css/modals/modals.css">
    <?php 
include_once("../../../php/usersession.php");
include_once("../../../php/listingItens.php");

if (isset($_GET['idPedido'])) {
var_dump($_GET['idPedido']);
$idPedido = $_GET['idPedido'];

$VendasDetail = $conexao->prepare("SELECT*FROM pedidos INNER JOIN pedidos_itens ON
            pedidos_itens.idPedidos = pedidos.idPedido JOIN produtos ON produtos.idProduto = pedidos_itens.idProdutos 
            JOIN usuarios ON usuarios.idUsuario = idCliente WHERE idPedido LIKE :idPedido");
          
          $VendasDetail->bindParam(":idPedido",$idPedido);
          $VendasDetail->execute();
        }

if (isset($_POST['AlterarPedido'])) {
    # alterando os Pedidos


    $ValorPago = $_POST['TPago'];
    $EstadoDoPedido = $_POST['EstadoPedido'];

$sqlQuery = "UPDATE pedidos SET totalPago = ?, EstatusPedido = ?, total = 0.00 WHERE idPedido = ?";
        $sqlPrepare = $conexao->prepare($sqlQuery); $sexecutar->execute($ValorPago,$EstadoDoPedido,$idPedido);
        echo "<script> window.location.href= 'infoPratileira';</script>";
}
?>
</head>
<body id="page-top">
<div id="wrapper">
   <ul class="navbar-nav  sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: rgba(2, 44, 99, 0.9);">
<a href="" class="sidebar-brand d-flex align-items-center justify-content-center">
<div class="sidebar-brand-icon">
     <i> <img src="../../Elementos/img/SAGE.jpg" height="20px" 
     style="border-radius: 1px;"></i>
</div>
<div class="sidebar-brand-text mx-1"> 
    <i style="font-size: 20px;"><?php echo $Empresa; ?></i>
</div>
</a>
<hr class="sidebar-divider my-0">
<li class="nav-item active">
    <a href="" class="nav-link  align-items-center">
        <i><img src="../../Elementos/img/store.svg" height="15px"></i>
        <span>TABELA PRODUTOS</span> </a>
</li>
<hr class="sidebar-divider">
<div class="sidebar-heading">
    SAGE
</div>
<li class="nav-item">
    <a href="../../Funcionarios/indexOperador.php" class="nav-link align-items-center">
        <i><img src="../../Elementos/img/painel-de-controle.png" height="14px"></i>
    <span>Dashboard</span>
    </a>
</li>
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
    Proutos da Loja
 </div>
 
 <!--- MENU DE Estoques -->
 <li class="nav-item">
    <a href="" class="nav-link collapsed" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-fw"><img src="../../Elementos/img/boxes-packing.svg"></i>
        <span>Estoques</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Movimentações: </h6>
            <a href="VisualizarProdutos.php?Estado=<?php echo $PRATILEIRA;?>" class="collapse-item"> Produtos Em Pratileira</a>
            <a href="VisualizarProdutos.php?Estado=<?php echo $STOCK;?>" class="collapse-item"> Produtos Em Estoque</a>
       
        </div>
    </div>
 </li>


 <hr class="sidebar-divider d-none d-md-block">
     <!-- Esconder menu -->
    <div class="text-center d-none d-md-inline">
<button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>

<!--/////////// EDTITANDO O CORPO DA PAGINA PRINCIPAL  ///////-->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
<nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow" style="background-color: rgb(2, 44, 99);">
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2">
    <i class="fa fa-bars"></i>
</button>

<!-- BARRA DE MENUS -->
  <div class="dropdown mb-1">
<button type="button" class="btn text-light dropdown-toggle" 
id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
 Vendas
</button>
<div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
    <a href="regitarSaida.php" class="dropdown-item">registar Venda</a>    
    <a href="relatorioVendas.php" class="dropdown-item">Relatório de Vendas</a>    
</div>
</div>

 <ul class="navbar-nav ml-auto">

 
<!-- ALERTAS DO SISTEMA -->
 <li class="nav-item dropdown no-arrow mx-1">
<a href="" class="nav-link dropdown-toggle" id="alertsDropdown" role="button"
data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
<i class="fas fa-bell fa-fw"></i>
<span class="badge badge-danger badge-counter">1</span>
</a>
<!-- LISTA DE ALERTAS  -->
<div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
<h6 class="dropdown-header"> Atenção </h6>
<a href="" class="dropdown-item d-flex align-items-center">
    <div class="mr-3">
        <div class="icon-circle bg-primary">
            <i class="fas fa-file-alt text-gray-300"></i>
        </div>
    </div>
    <div> 
        <div class="small text-gray-600"> txt</div>
        <span class="font-weight-bold"> Aviso</span>
    </div>
</a>
 <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
</div>
 </li>
 <!----- BOTÃO DO USUÁRIO ---->
 <li class="nav-item dropdown no-arrow">
     <a href="" class="nav-link dropdown-toggle" id="userDropdown"
     role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <span class="mr-2 d-none d-lg-inline text-gray-500 small"> 
<?php echo $NomeSessao; ?>
    </span>
    <img src="../../Elementos/img/user.svg"  class="img-profile rounded-circle">
</a>
<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
<a href="" class="dropdown-item">
    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
    Meu Perfil
</a>
<a href="" class="dropdown-item">
    <i class="fas fa-cogsfa-sm fa-fw mr-2 text-gray-400"></i>
    Alterar Senha
</a>
<a href="" class="dropdown-item" data-toggle="modal" data-target="#logoutModal">
    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
    Terminar Sessão
</a>
</div>
</li>
</ul>
</nav>

<!-------------- MAIS SOBRE O ITEM OU PRODUTO  --------------->
<div class="container-fluid" style="height: 110vh;">
    <h1 class="h3 mb-4 text-gray-800"> Detalhes da Venda</h1>

<div class="container">
    <section class="usersinfo"> 
        
        <div class="informations">
            
    <?php 
while ($infoVenda=$VendasDetail->fetch(PDO::FETCH_ASSOC)) {
    #formatando datas
$dataVenda = date('H:m:s - d/m/Y', strtotime($infoVenda['dataPedido']));

    # Listando Itens
    
    echo "<hr>";
    echo "<h6>Informações da Compra</h6>";
    echo "<hr>";
 echo "<div class='info'><b>Pedido NUMERO:</b> <p>$infoVenda[idPedido]</p> </div>";
 echo "<div class='info'><b>Nome do Cliente:</b> <p>$infoVenda[nomeUsuario]</p> </div>";
 echo "<div class='info'><b>NOME DO PRODUTO:</b> <p>$infoVenda[nomeProduto]</p> </div>";
 echo "<div class='info'><b>Quantidade Requerida:</b> <p>$infoVenda[quantidade]</p> </div>";
 echo "<div class='info'><b>TOTAL A PAGAR:</b> <p>$infoVenda[total] Kz</p> </div>";
 echo "<div class='info'><b>TOTAL Pago:</b> <p>$infoVenda[totalPago] Kz</p> </div>";
 echo "<div class='info'><b>PREÇO DO ITEM:</b> <p>$infoVenda[Preco] Kz</p> </div>";
 echo "<hr>";
 echo "<h6>Status da Entrega</h6>";
 echo "<hr>";
 echo "<div class='info'><b>Estatu da Entrega: </b> <p>$infoVenda[EstatusPedido]</p> </div>";
 echo "<div class='info'><b>Endereço da Entrega: </b> <p>$infoVenda[enderecoEntrega]</p> </div>";
 echo "<div class='info'><b>Preferencia de Pagamento: </b> <p>$infoVenda[metodoPedido]</p> </div>";
 echo "<div class='info'><b>Outras Observações: </b> <p>$infoVenda[observacoes]</p> </div>";

 echo "<hr>";
}
?>
</div>
<div class="ButtonsAction">
    <button type="button" data-bs-toggle="modal" data-bs-target="#modalSignin"> Atender Pedido</button>
</div>
</section>

</div>
</div>


<footer class=" sticky-footer" style="background-color: rgb(2, 44, 99);">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span> Copyright &copy; Vidral 2024 </span>
        </div>
            <span class="text-white">Criado por Ozingei Claveiro</span>
        </div>
    </footer>
</div>
<a href="#page-top" class="scroll-to-top rounded">
    <i class="fas fa-angle-up"></i>
</a>










<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"> Prentende Terminar Sessão</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
            </div>
        <div class="modal-body"> Selecione Cancelar para ficar, ou sim para sair</div>
        <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-primary" href="../../Elementos/php/logout.php">Sim</a>
        </div>
        </div>
    </div>
</div>

 <!------------------ FORMULARIO DE ALTERACAO DE PRODUTOS------------>
<div class="modal fade" tabindex="-1" role="dialog" id="modalSignin" aria-hidden="true">
 <div class="modal-dialog" role="document">
    <div class="modal-content rounded-4 shadow">
        <div class="modal-header p-5 pb-4 border-bottom-0">
    <h1 class="fw-bold mb-0 fs-6"> Alterar Estatus do Produto</h1>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
    <div class="modal-body p-5 pt-0">
        <form action="infoPratileira.php" id="formAlterarEstado" method="post">
            <input type="hidden" name="id_produto" value= <?php echo $idPedido; ?>>
        <label for="">Total Pago</label><br>
        <input type="number" name="TPago" id="" placeholder="Total Pago Pelo Cliente" required>
        <label for=""> Estado Atual:</label>
        <select name="EstadoPedido" id="" class="form-control rounded-2" required>
            <option value="Pago">Pago</option>
            <option value="Cancelado">Cancelado</option>
        </select>
    </div><br>
      <input type="submit" value="AlterarPedido" class="w-100 mb-2 btn btn-lg rounded-3 btn-primary">    
</form>
    </div>
    </div>


<!--SCRIPTS DA PAGINA -->
<script src="../../Elementos/css/bootstrap/vendor/jquery/jquery.min.js"></script>
<script src="../../Elementos/css/bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../Elementos/css/bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../../Elementos/css/bootstrap/js/sb-admin-2.min.js"></script>

<script src="../../Elementos/css/assets/dist/js/bootstrap.bundle.min.js"></script>

<script>
    
</script>
</body>
<style>
 @media (max-width: 1000px) {
 .container .userinfo{
  flex-direction: column;
    }
}
</style>
</html>
