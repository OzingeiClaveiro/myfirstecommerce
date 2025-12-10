<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <link rel="shortcut icon" href="../Elementos/img/SAGE.jpg" type="image/x-icon">
    <link rel="stylesheet" href="../Elementos/css/index.css">
    <link rel="stylesheet" href="../Elementos/css/formEmpresa.css">
    <title>Cadastrar Empresa</title>
</head>
<body>
    <main>
    <header class="main-header">
 <nav class="links-no-responsive">
        <h2>   <img src="../Elementos/img/SAGE.jpg" height="35px">SAGE</h2>
         <button onclick="menuDisplay()"><img src="../Elementos/img/menu-hamburguer.png" class="icon" height="20px"></button>
        </nav>
        <ul class="second-header">
            <li><a href="../index.html">Pagina Inicial</a></li>
            <li><a href="loginUsuario.php">Login De Usuário</a></li>
            <li><a href="CadastrarUsuario.php">Cadastrar Usuário</a></li>
            <li><a href="">Guia de Usuário</a></li>
        </ul>
        <nav class="responsive-menu">
    <button onclick="blockMenu()" class="icon"><img src="../Elementos/img/cruz.png" height="20px"></button>
    <ul>
        <li><a href="../index.html">Pagina Inicial</a></li>
         <li><a href="loginUsuario.php">Login De Usuário</a></li>
       <li><a href="CadastrarUsuario.php">Cadastrar Usuário</a></li>
        <li><a href="">Guia de Usuário</a></li> 
       </ul>
</nav>
</header>
    
<section class="form-empresa">
    <h3> INSIRA OS DADOS DA EMPRESA</h3>
    <br><br>
    <form action="../Elementos/php/SalvarEmpresa.php" method="post">
    <div class="all-elements">

        <div class="separate-elements">
            <label for="">Nome da Empresa:</label>
            <input type="text" name="NomeEmpresa" id="Nome" placeholder="Nome Da Empresa" required> <br><br>
    <label for="">E-mail da Empresa:</label>
            <input type="text" name="EmailEmpresa" id="email" placeholder="emailempresa@exemplo.com" required><br><br>
   <label for="">Crie uma Empresa:</label>
            <input type="password" name="SenhaEmpresa" id="" placeholder="Senha da Empresa" required> <br>
 </div>
 <div class="separete-selects">
    <label for="">Tipo de Empresa:</label>
    <select name="TipoEmpresa" id="" required>
        <option value="E.Comercial">Empresa Comercial</option>
        <option value="P.Servicos">Prestadora de Serviços</option>
    </select> <br><br>
    <label for="">Conta da Empresa:</label>
    <select name="ContaEmpresa" id="" required>
        <option value="Activa">Activa</option>
        <option value="Bloqueada">Bloqueada</option>
    </select> <br><br><br>
    <input type="submit" value="Cadastrar Empresa" name="CadastrarEmpresa">
</div>
</div>
    </form>
</section>


</main>
<script>
 function menuDisplay() {
 document.getElementsByClassName("responsive-menu")[0].style.display = "block";
}
function blockMenu() {
    document.getElementsByClassName("responsive-menu")[0].style.display = "none";
}
</script>
</body>
<style>
    @media (max-width: 1000px) {
        
        .form-empresa{ 
            position: relative;
             transform: translate(-50%,-50%);
             width: 90%;
        }
    }
</style>
</html>