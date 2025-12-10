<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAGE - Painel Administrativo</title>
    <link rel="stylesheet" href="../Elementos/css/index.css">
    <link href="../Elementos/css/bootstrap/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="../Elementos/css/bootstrap/css/sb-admin-2.min.css">
    <link rel="shortcut icon" href="../Elementos/img/SAGE.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">
    <?php 
 include_once("../../php/usersession.php");

 
 ?>
</head>
<body id="page-top">
    
<div id="wrapper">
    <ul class="navbar-nav  sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: rgba(2, 44, 99, 0.9);">
<a href="" class="sidebar-brand d-flex align-items-center justify-content-center">
<div class="sidebar-brand-icon">
     <i> <img src="../Elementos/img/SAGE.jpg" height="20px" 
     style="border-radius: 1px;"></i>
    </div>
<div class="sidebar-brand-text mx-1"> 
    <i style="font-size: 20px;"> O Mercado</i>
</div>
</a>
<hr class="sidebar-divider my-0">
<li class="nav-item active">
    <a href="" class="nav-link  align-items-center">
        <i><img src="../Elementos/img/store.svg" height="15px"></i>
        <span>DASHBOARD</span> </a>
</li>
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
    Proutos da Loja
 </div>
 <!-- MENU DE Produtos-->
 <li class="nav-item">
    <a href="" class="nav-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
    <i class="fas fa-fw"><img src="../Elementos/img/boxes-stacked.svg" alt=""></i>
      <span>Produtos</span>
    </a>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
    <h6 class="collapse-header"> Operações: </h6>
        <a href="../Estoques/CadastrarProdutos.php" class="collapse-item">Adicionar Produtos</a>
        <a href="../Estoques/VisualizarProdutos.php" class="collapse-item">Lista de Produtos</a>
        <a href="" class="collapse-item">Categorias de Produtos</a>
        </div>
    </div>
 </li>
 
 <!--- MENU DE Estoques -->
 <li class="nav-item">
    <a href="" class="nav-link collapsed" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-fw"><img src="../Elementos/img/boxes-packing.svg"></i>
        <span>Estoques</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Movimentações: </h6>
            <a href="../Estoques/VisualizarProdutos.php?Estado=<?php echo $PRATILEIRA;?>" class="collapse-item"> Produtos Em Pratileira</a>
            <a href="../Estoques/VisualizarProdutos.php?Estado=<?php echo $STOCK;?>" class="collapse-item"> Produtos Em Estoque</a>
            <a href="../Estoques/VisualizarProdutos.php?Estado=<?php echo $EMER;?>" class="collapse-item"> Deletados</a>
        </div>
    </div>
 </li>
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
    Vendas
 </div>
 <li class="nav-item">
    <a href="" class="nav-link collapsed" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
        <i class="fas fa-fw"><img src="../Elementos/img/chart-column.svg"></i>
        
        <span>Pedidos</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Pedidos Clientes: </h6>
            <a href="../Estoques/Relatorios/saldosEstoque.php?pedido=<?php echo $PEDIDOPAGO; ?>" class="collapse-item"> Competados</a>
            <a href="../Estoques/Relatorios/saldosEstoque.php?pedido=<?php echo $PEDIDOPENDENTE; ?>" class="collapse-item"> Pendentes</a>
            <a href="../Estoques/Relatorios/saldosEstoque.php?pedido=<?php echo $PEDIDOCANCELADO; ?>" class="collapse-item"> Cancelados</a>
        </div>
    </div>
 </li>
 <!---RELATÓRIOS Financeiros-->
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
 Clientes da Loja
 </div>
 <li class=" nav-item active">
    <a href="" class="nav-link">
        <i class="fas fa-fw"> <img src="../Elementos/img/piggy-bank.svg" alt=""></i>
        <span>Nossos Clientes</span>
    </a>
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
<nav class="navbar navbar-expand navbar-light  topbar mb-4 static-top shadow" style="background-color: rgba(2, 44, 99, 1);">
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
</button>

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
    <img src="../Elementos/img/user.svg"  class="img-profile rounded-circle">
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
        <h1 class="h3 mb-0 text-gray-800"> Painel Administrativo</h1>
    </div>
    
    <!----?????????????????????????????-->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
    Total de Produtos</div>
    <div class="h5 mb-0 font-weight-bold text-gray-800"> 
        <?php 
        while ($Produtos=$listingProducts->fetch(PDO::FETCH_ASSOC)) { echo  $Produtos['totalprodutos'] != 0 ? $Produtos['totalprodutos'] : '0';}
        ?>
    </div>
                </div>
    <div class="col-auto">
        <i class="fas fa-box fa-2x text-gray-300"></i>
    </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                Vendas Concluídas
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php 
            while ($saidas=$listingSales->fetch(PDO::FETCH_ASSOC)) { echo $saidas['totaldesaidas']; }
                ?>
            </div>
        </div>
        <div class="col-auto">
            <i class="fas fa-chart-area fa-2x text-gray-300"></i>
        </div>        
        </div>
        </div>
    </div>
</div>
<!------------------------------>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Pedidos Pendentes
            </div>
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="h5 mb-0 mr-2 font-weight-bold text-gray-800"> 
                <?php 
                while ($Lucro=$listingExanges->fetch(PDO::FETCH_ASSOC)) { echo $Lucro['pendentes']; }
                ?> 
                    </div>
                </div>
                <div class="col-auto">
                    
                    <i class="fa fa-2x fa-donate text-gray-500"></i>
            </div>
            </div>
        </div>
            </div>
        </div>
    </div>
</div>
</div>

<!---////LISTA DE SAÍDAS DA EMPRESA //// -->
<div class="row">
     <!--- GRÁFICOS -->
     <div class="col-xl-8 col-lg-7">
         <div class="card shadow mb-4">
             <div class="card-header py-3">
                 <h6 class="m-0 font-weight-bold text-primary"> GANHOS MENSAIS</h6>
</div>
<div class="card-body">
    <div class="chart-bar">
        <canvas id="myBarChart"></canvas>
        <!-- SCRIPT DE GRAFICOS-->


</div>
<hr>
</div>
</div>

</div>

<!-- GRAFICOS DE PRODUTOS-->
<div class="col-xl-4 col-lg-5">
    <div class="card shadow mb-4">
        <!--LISTA DROPDOWN DO SISTEMA-->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"> Margem de Entregas</h6>
   
</div>
<!-- ELEMENTOS DO GRAFICO-->
 <div class="card-body">
    <div class="chart-pie pt-4 pb-2">
        <canvas id="myPieChart"></canvas>
    </div>
    <div class="mt-4 text-center small">
    <span class="mr-2">
        <i class="fas fa-circle text-primary"></i> Entregas
    </span>
    <span class="mr-2">
        <i class="fas fa-circle text-success"></i>
       Cancelados
    </span>
    <span class="mr-2">
        <i class="fas fa-circle text-info"></i> Perdas
    </span>
</div>
 </div>
    </div>
    </div>
</div>
</div>

</div>
<footer class=" sticky-footer" style="background-color: rgb(2, 44, 99);">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span> Copyright &copy; O Mercado 2025 </span>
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
            <button class="btn btn-primary" type="button" data-dismiss="modal">Cancelar</button>
            <a class="btn btn-danger" href="../../php/logout.php">Sim</a>
        </div>
    </div>
    </div>
</div>
<script src="../Elementos/css/bootstrap/vendor/jquery/jquery.min.js"></script>
<script src="../Elementos/css/bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../Elementos/css/bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>

<script src="../Elementos/css/bootstrap/js/sb-admin-2.min.js"></script>
<script src="../Elementos/css/bootstrap/vendor/chart.js/Chart.js"></script>

<script src="../Elementos/css/bootstrap/js/demo/chart-bar-demo.js"></script>
<script src="../Elementos/css/bootstrap/js/demo/chart-pie-demo.js"></script>


</main>

</body>
</html>