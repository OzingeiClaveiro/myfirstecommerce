<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <link rel="stylesheet" href="../Elementos/css/index.css">
    <link rel="stylesheet" href="../Elementos/css/formEmpresa.css">
    <link rel="shortcut icon" href="../Elementos/img/SAGE.jpg" type="image/x-icon">
    <title>SAGE - Login de Usuário</title>
</head>
<body>
    <main>
            <header class="main-header">
 <nav class="links-no-responsive">
        <h2>   <img src="../Elementos/img/SAGE.jpg" height="35px">SAGE</h2>
         <button onclick="menuDisplay()"><img src="../Elementos/img/menu-hamburguer.png" class="icon" height="20px"></button>
        </nav>
        <ul class="second-header">
            <li><a href="../../index.php">Pagina Inicial</a></li>

        <li><a href="">Guia de Usuário</a></li>
    </ul>
    <nav class="responsive-menu">
    <button onclick="blockMenu()"  class="icon"><img src="../Elementos/img/cruz.png" height="20px"></button>
    <ul>
        <li><a href="../../index.php">Pagina Inicial</a></li>
        <li><a href="">Guia de Usuário</a></li> 
       </ul>
</nav>
</header>
    <section class="form-empresa">
        <h3>Iniciar Sessão de Administrador <br>
       <img src="../Elementos/img/SAGE.jpg" alt="" height="120px">
    </h3>
        <br>
    <form action="../../php/loginUsuario.php" method="post">
        <label for="">Nome :</label>
        <input type="text" name="NomeDeUsuario" id="" placeholder="Nome de Usuário" required><br><br>
        <label for="">Senha :</label>
        <input type="password" name="SenhaDeUsuario" id="" placeholder="Senha de Usuário" required><br><br>
        <input type="submit" value="Entrar" name="IniciarSessao" class="login">
    </form>
    </section>
    <script>
 function menuDisplay() {
 document.getElementsByClassName("responsive-menu")[0].style.display = "block";
}
function blockMenu() {
    document.getElementsByClassName("responsive-menu")[0].style.display = "none";
}
</script>
    </main>
</body>
<style>
    .form-empresa form  input{ 
    padding: 12px;
    width: 90%;
    border: none;
    background-color: rgba(7, 41, 73, 0.3);
    border-radius: 12px;
    color: rgba(2, 44, 99, 0.9); 
    outline: none;
}
.form-empresa h3{ 
    text-align: center;
}
.form-empresa{ 
    width: 40%;
    text-align: center;
    display: flex;
    transform: translate(-50%,-50%);
}
.form-empresa form .login{ 
    background-color: rgba(2, 44, 99, 0.9);
    color: #fff;
    width: 98%;
}
@media (max-width: 1000px) {
  .form-empresa{ 
    position: relative;
    width: 60%;
    text-align: center;
    display: flex;
flex-direction: column;
    transform: translate(-50%,-60%);
    height: 60vh;
}  
.form-empresa h3 img{ 
display: none;
}
.form-empresa form{ 
    margin-top: 2pc;
}
}
</style>
</html>