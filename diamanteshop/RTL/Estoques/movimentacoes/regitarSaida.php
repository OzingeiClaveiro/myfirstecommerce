<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAGE - Painel Administrativo</title>
    <link rel="stylesheet" href="../../Elementos/css/formProduto.css">
    <link href="../../Elementos/css/bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="../../Elementos/css/bootstrap/css/sb-admin-2.min.css">
     <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
<?php 
 include_once("../../Elementos/php/usersession.php");
 include_once("../../Elementos/php/listingItens.php");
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
        <span>REGISTAR VENDA</span> </a>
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
            <a href="VisualizarProdutos.php?Estado=<?php echo $EMER;?>" class="collapse-item"> Estoque de Emergencia</a>
        </div>
    </div>
 </li>
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
    Vendas e Saldos
 </div>
 <li class="nav-item">
    <a href="" class="nav-link collapsed" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
        <i class="fas fa-fw"><img src="../../Elementos/img/chart-column.svg"></i>
        <span>Saídas</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Movimentações: </h6>
            <a href="" class="collapse-item"> Saldos</a>
            <a href="" class="collapse-item"> Prejuízos</a>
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
 Produtos
</button>
<div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
    <a href="VisualizarProdutos.php" class="dropdown-item">Visualizar Produtos</a>    
</div>
</div>

  <div class="dropdown mb-1" style="margin-left: 1pc;">

<button type="button" class="btn text-light dropdown-toggle" 
id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
 Vendas
</button>
<div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
    <a href="../../Estoques/movimentacoes/relatorioVendas.php" class="dropdown-item">Relatório de Vendas</a>    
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

<!---- CONTEÚDO DA PAGINA--->
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Registar Venda</h1>
    </div>
    
    <!----?????????????????????????????-->
    <div class="row" style="height: 120vh;">
 <section class="form-empresa">
    <h3>Crie o Registo da Venda</h3>
    <br>
    <form action="../../Elementos/php/saveVenda.php" method="post">
        <div class="all-elements">
    <input type="hidden" name="idUser" value="<?php echo $NomeSessao; ?>">

    <div class="separate-elements">

        <label for="">Quantidade de Itens: </label><br>
        <input type="number" name="qtdVenda" id="" placeholder="Informe a Quantidade de Produtos" required>
        <br><br>
        <label for="">Forma de Pagamento: </label><br>
        <select name="FormaPagamento" id="input">

            <option value="Cash">Dinheiro</option>
            <option value="Cartão">Cartão</option>
        </select>
        <br><br>
</div>

    <div class="separete-selects">
          <label for="">Nome Do Produto:</label><br>
    <select name="ProdutoVenda" id="" required>
        <?php 
    while ($ProdutosVenda=$listandoVendas->fetch(PDO::FETCH_ASSOC)) {
    echo "<option value='$ProdutosVenda[idProduto]'>$ProdutosVenda[nomeProduto]</option>";
    }
        ?>
    </select><br><br>

    <label for="">Tipo De Item: </label><br>
        <select name="TipoCompra" id="">
            <option value="Grosso">Lote Completo</option>
            <option value="Retalho">Unidade</option>
        </select><br><br>
        <input type="submit" value="Vender" name="registarVenda" onclick="Vendido()" id="input">
    </div>
        </div>
    </form>
 </section>
</div>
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
</div>

<!--IR PARA O TOP DA PAGINA-->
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



<script src="../../Elementos/css/bootstrap/vendor/jquery/jquery.min.js"></script>
<script src="../../Elementos/css/bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../Elementos/css/bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

<script src="../../Elementos/css/bootstrap/js/sb-admin-2.min.js"></script>
<script>
      function Vendido(){
        alert("Produto Vendido com Sucesso");
     location.reload();
    }
</script>
</main>

</body>
<style>
    
.form-empresa .all-elements .separate-elements{ 
    width: 45%;
    margin-top: -2pc;
}
.form-empresa .all-elements .separete-selects{ 
    width: 25%;
}
.form-empresa .all-elements .separate-elements #input{ 
    width: 100%;    
    padding: 6px;
    border: none;
    background-color: rgba(7, 41, 73, 0.3);
    border-radius: 6px;
    color: rgba(2, 44, 99, 0.9); 
    outline: none;
}
@media screen and (max-width: 1000px){ 
 .form-empresa .all-elements .separate-elements{ 
    width: 100%;
    margin-top: 0pc;
}   
.form-empresa .all-elements .separete-selects{ 
    width: 80%;
    text-align: center  ;
}

}
</style>
</html>