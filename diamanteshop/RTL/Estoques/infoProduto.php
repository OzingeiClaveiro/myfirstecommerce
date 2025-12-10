<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>SAGE - Sobre Produto</title>
    <link rel="stylesheet" href="../Elementos/css/bootstrap/vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../Elementos/css/bootstrap/css/sb-admin-2.min.css">
    <link rel="stylesheet" href="../Elementos/css/info.css">
    <link rel="shortcut icon" href="../Elementos/img/SAGE.jpg" type="image/x-icon">
    <link rel="stylesheet" href="../Elementos/css/assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Elementos/css/modals/modals.css">
    <?php 
include_once("../../php/usersession.php");
include_once("../../php/listingItens.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    # Update datas
    
    $id = $_POST['id_produto'];
    $Estado = $_POST['EstadoProduto'];


    $updateData = "UPDATE produtos SET EstadoAtual = ? WHERE idProduto = ?";
        $exec = $conexao->prepare($updateData);
    $exec->execute([$Estado,$id]);

}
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
    <i style="font-size: 20px;"><?php echo $Empresa; ?></i>
</div>
</a>
<hr class="sidebar-divider my-0">
<li class="nav-item active">
    <a href="" class="nav-link  align-items-center">
        <i><img src="../Elementos/img/store.svg" height="15px"></i>
        <span>TABELA PRODUTOS</span> </a>
</li>
<hr class="sidebar-divider">
<div class="sidebar-heading">
    SAGE
</div>
<li class="nav-item">
    <a href="../Administracao/index.php" class="nav-link align-items-center">
        <i><img src="../Elementos/img/painel-de-controle.png" height="14px"></i>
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
        <i class="fas fa-fw"><img src="../Elementos/img/boxes-packing.svg"></i>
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
        <i class="fas fa-fw"><img src="../Elementos/img/chart-column.svg"></i>
        <span>Saídas</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Movimentações: </h6>
            <a href="" class="collapse-item"> Vendas</a>
            <a href="" class="collapse-item"> Saldos</a>
            <a href="" class="collapse-item"> Prejuízos</a>
        </div>
    </div>
 </li>
 <!---RELATÓRIOS Financeiros-->
 <hr class="sidebar-divider">
 <div class="sidebar-heading">
 Relatórios Finaceiros
 </div>
 <li class=" nav-item active">
    <a href="" class="nav-link">
        <i class="fas fa-fw"> <img src="../Elementos/img/piggy-bank.svg" alt=""></i>
  <span>Financeiro</span>
    </a>
 </li>
 <hr class="sidebar-divider">
 <div class="sidebar-heading"> Gestão de Funcionários</div>
 <li class="nav-item active">
    <a href="" class="nav-link">
        <i class="fas fa-fw"><img src="../Elementos/img/usuarios-alt.png" height="16px"></i>
   <span>Funcionários a Loja</span>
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
<nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow" style="background-color: rgb(2, 44, 99);">
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2">
    <i class="fa fa-bars"></i>
</button>

<!-- BARRA DE MENUS -->
  <div class="dropdown mb-1">
<button type="button" class="btn text-light dropdown-toggle" 
id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
 Fornecedores
</button>
<div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
    <a href="../Administracao/CadastrarFornecedor.php" class="dropdown-item">Cadastrar Fornecedor</a>    
    <a href="#" class="dropdown-item">Lista de Fornecedor</a>    
</div>
</div>

 <!-- BARRA DE FORNECEDORES -->
<!-- BARRA DE MENUS -->
  <div class="dropdown mb-1">
<button type="button" class="btn text-light dropdown-toggle" 
id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
 Produtos
</button>
<div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
    <a href="CadastrarProdutos.php" class="dropdown-item">Cadastrar Produtos</a>    
    <a href="VisualizarProdutos.php" class="dropdown-item">Lista de Produtos</a>    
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

<!-------------- MAIS SOBRE O ITEM OU PRODUTO  --------------->
<div class="container-fluid" style="height: 240vh;">
    <h1 class="h3 mb-4 text-gray-800"> Mais Sobre o Produto</h1>

<div class="container">
    <section class="usersinfo"> 
        
        <div class="informations">
            
    <?php 
while ($infoProduto=$ProductDetails->fetch(PDO::FETCH_ASSOC)) {
    #formatando datas
$dataCompra = date('d/m/Y', strtotime($infoProduto['datadeAquisicao']));

    # Listando Itens
    
    echo "<hr>";
    echo "<h6>Informações do Produto</h6>";
    echo "<hr>";
 echo "<div class='info'><b>ID PRODUTO:</b> <p>$infoProduto[idProduto]</p> </div>";
 echo "<div class='info'><b>NOME DO PRODUTO:</b> <p>$infoProduto[nomeProduto]</p> </div>";
 echo "<div class='info'><b>MARCA DO PRODUTO:</b> <p>$infoProduto[marcaProduto]</p> </div>";
 echo "<div class='info'><b>MODELO DO PRODUTO:</b> <p>$infoProduto[modeloProduto]</p> </div>";
 echo "<div class='info'><b>CATEGORIA:</b> <p>$infoProduto[nomeCategoria]</p> </div>";
 echo "<div class='info'><b>Detalhes do Produto: </b> <p>$infoProduto[descricaoProduto]</p> </div>";
 echo "<hr>";
 echo "<h6>Detalhes do Estoque</h6>";
 echo "<hr>";
 echo "<div class='info'><b>QUANTIDADE DE ITENS:</b> <p>$infoProduto[quantidadeEmStock]</p> </div>";

 echo "<div class='info'><b>Estado Atual: </b> <p>$infoProduto[EstadoAtual]</p> </div>";
 echo "<div class='info'><b>Data de Cadastro: </b> <p>$dataCompra</p> </div>";
 echo "<div class='info'><b>Preço de Aquisição: </b> <p>". number_format($infoProduto['precoProduto'],2) ." Kz</p> </div>";
 echo "<hr>";
 echo "<h6>Status do Produto</h6>";
 echo "<hr>";
 echo "<div class='info'><b>Preço de Venda: </b> <p>". number_format($infoProduto['precoProduto'],2) ." Kz</p> </div>";
 echo "<div class='info'><b>Estado Atual dos Lotes: </b> <p>$infoProduto[TipoDeStock]</p> </div>";
 echo "<hr>";
 echo "<h6>Imagem do Produto</h6>";
 echo "<hr>";
 echo "<div class='info'>

  <img src= '../$infoProduto[imagemProduto]' height='200px' width='60%'> </div>";

}
?>
</div>
<div class="ButtonsAction">
    <button type="button" data-bs-toggle="modal" data-bs-target="#modalSignin">Adicionar A Pratileira</button>
    <button type="button">Editar Dados</button>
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
 <!------------------ FORMULARIO DE ALTERACAO DE PRODUTOS------------>
<div class="modal fade" tabindex="-1" role="dialog" id="modalSignin" aria-hidden="true">
 <div class="modal-dialog" role="document">
    <div class="modal-content rounded-4 shadow">
        <div class="modal-header p-5 pb-4 border-bottom-0">
    <h1 class="fw-bold mb-0 fs-6"> Alterar Estatus do Produto</h1>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
    <div class="modal-body p-5 pt-0">
        <form id="formAlterarEstado" method="post">
            <input type="hidden" name="id_produto" value= <?php echo $idProduto; ?>>
        <label for=""> Escolha o Estado:</label>
        <select name="EstadoProduto" id="" class="form-control rounded-2" required>
            <option value="Em Pratileira">Pratileira</option>
            <option value="Emergência">Emergência</option>
        </select>
    </div><br>
      <input type="submit" value="Alterar" class="w-100 mb-2 btn btn-lg rounded-3 btn-primary">    
</form>
    </div>
    </div>
 </div>
</div>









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
                    <a class="btn btn-primary" href="../Elementos/php/logout.php">Sim</a>
        </div>
        </div>
    </div>
</div>

<!--SCRIPTS DA PAGINA -->
<script src="../Elementos/css/bootstrap/vendor/jquery/jquery.min.js"></script>
<script src="../Elementos/css/bootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../Elementos/css/bootstrap/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../Elementos/css/bootstrap/js/sb-admin-2.min.js"></script>

<script src="../Elementos/css/assets/dist/js/bootstrap.bundle.min.js"></script>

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
