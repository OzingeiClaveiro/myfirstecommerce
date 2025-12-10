<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (isset($_SESSION['id_usuario'])) {

            $_SESSION['nome_usuario'];
            $_SESSION['email_Usuario'];
}
 require "php/Conexao.php";
 
#usca todas as categorias com suas subcategorias numa única consulta
$selecionarCategorias = "SELECT*FROM categorias WHERE idLoja = 3 order by idCategoria asc";
$stmt = $conexao->query($selecionarCategorias);
$resultados = $stmt->fetch(PDO::FETCH_ASSOC);


 
// Listando todos Os Produtos
if (isset($_GET['idMenu'])) {
$Categoria = $_GET['idMenu'];

  $listingProdutos = $conexao->prepare("SELECT * FROM produtos p INNER JOIN categorias c ON c.idCategoria = p.idCategoria
WHERE p.idCategoria = :idMenu AND p.idLoja  = 3 AND p.Estado = 'Disponível' ORDER BY p.idProduto ASC");
$listingProdutos->bindParam(":idMenu",$Categoria);
$listingProdutos->execute();

}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O Mercado WebStore</title>
    <link rel="shortcut icon" href="files/image_1757663968165.jpeg" type="image/x-icon">
    <link rel="stylesheet" href="dist/css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <main class="corp-introducing">
     
        <!-- NAVBAR E ULs   LINKS PARA ACEDER AS PÁGINAS-->
        <!--início da nav-->
<header class="navhead">
  <div class="logo">
    <img src="files/LOGODIAMANTE.png" alt="" height="65px">
  </div>
  <h1>DIAMANTE ELETRONICOS</h1>
  <ul class="mb-2">
    <li class="nav-item">
      <a class="nav-link" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCarrinho">
        <i class="bi bi-cart4" style="font-size: 40px;"></i>
      </a>
    </li>
  </ul>
</header>
        
     <nav class="navbar navbar-expand-lg" style="text-align:center; 
  background-color: rgba(5, 92, 127, 1);">
  <div class="container-fluid">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav" id="ul">
                <style>
          #ul{
justify-content: space-between;
list-style: none;
justify-content: center;
margin-left: 3%;

}
#ul li{ 
  margin: 0 2.9rem;
  font-size: 18px;

  text-align: center; align-items: center;

           }
#ul ul #drop{ 
  margin: 0;
  font-size: 18px;
background-color: rgba(5, 92, 127, 1);
  text-align: center; align-items: center;

           }

#ul #drop>a:hover{ 
background-color: rgba(157, 23, 135, 0.6);
  }

           #ul li a{ 
            color: #fff;
          text-transform: lowercase;
          }
        
          
        </style>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-list-stars"></i> 
          Categorias
    
          </a>
          <ul class="dropdown-menu">
      <?php 
      $list = $conexao->prepare("SELECT * FROM categorias WHERE idLoja = 3 ORDER BY nomeCategoria ASC"); $list->execute();
      while ($c = $result = $list->fetch()):
        
      ?>
            <li  id="drop"><a class="dropdown-item" href="produtos.php?idMenu=<?=$c['idCategoria'] ?>"><?= htmlspecialchars($c['nomeCategoria']) ?></a></li>

          <?php endwhile; ?>
           
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">
            <i class="bi bi-ui-checks-grid"></i> Início
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">
            <i class="bi bi-shop"></i>
            Sobre Nós
          </a>
        </li>
   
         <li class="nav-item">
          <a class="nav-link" href="login.php">
            <i class="bi bi-person-fill"></i>
           Iniciar Sessão
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="CadastrarUsuario.php">
            <i class="bi bi-person-plus"></i>
         Cadastrar-se
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        

</main>

<a href="https://www.google.com/maps/place/JAC+ANGOLA+AUTOMOBILE+COMPANY+LDA/@-8.9791384,13.1904997,135m/data=!3m1!1e3!4m6!3m5!1s0x1a521f77d5a0f461:0xe400a5dfa980c40a!8m2!3d-8.9791482!4d13.1907482!16s%2Fg%2F11l8ls6y73?authuser=0&entry=ttu&g_ep=EgoyMDI1MTExMC4wIKXMDSoASAFQAw%3D%3D"
target="_blank" rel="noopener noreferrer" class="local">
<i class="bi bi-geo-alt"></i> Estamos  Localizados na Via Expressa Sentido Benfica de Frente ao BFA nas Instalações da JAC MOTORS ANGOLA
</a>
<br>
<br>
<!-- Produtos -->
<div class="container py-5">
<h1 style="text-transform: uppercase; color: rgba(5, 92, 127, 1);">Quem Somos</h1>

<section class="content">
  <style>
    .local{ 
      text-decoration: none; 
      font-family: monospace;
      text-align: right;
      padding: 3px 3px;
      color: rgba(7, 112, 147, 1);
    }
    .container{ 
      width: 70%; font-size: 18.5px; color: rgba(4, 59, 78, 1); font-family: 'Courier New';
     }
      .content li{ 
      padding: 3px 4px;
    }
    .content ul{ 
      list-style: square;
    }
  </style>
Na  <b> Diamante Eletrônicos ,</b> acreditamos que cada cliente merece acesso a produtos de qualidade <br> que tornam o dia a dia mais prático, confortável e moderno.
 Somos uma loja dinâmica e inovadora, dedicada a oferecer uma ampla variedade de artigos que atendem  às necessidades de famílias,  profissionais e empreendedores.
 <br><br>
<b style="color: rgba(5, 92, 127, 1);"> Nossa Missão </b> <br>
Ser reconhecida como uma das principais referências em vendas de produtos diversos em Angola, 
destacando‑nos pela confiança, variedade e excelência no atendimento. 
Queremos ser a loja que conecta tecnologia, estilo e utilidade em um só lugar.
<br><br>
<b style="color: rgba(5, 92, 127, 1);"> O que oferecemos ?</b>
 <ul>
<li>Na Diamante Eletrônicos você encontra:</li>
<li>Eletrodomésticos que facilitam o dia a dia.</li>
<li>Roupas e acessórios de moda para todos os estilos.</li>
<li>Utensílios de cozinha práticos e modernos.</li>
<li>Mobílias que transformam ambientes.</li>
<li>Automóveis e acessórios para mobilidade e conforto.</li>
   
  </ul>
<br><br>
<b style="color: rgba(5, 92, 127, 1);"> Por que escolher a Diamante Eletrônicos?</b>
<ul>

  <li>Variedade incomparável: tudo o que você precisa em um só lugar.</li>
  <li>Atendimento próximo e humano: valorizamos cada cliente como parte da nossa história.</li>
  <li>Potencial de crescimento: estamos em constante evolução para oferecer sempre mais.</li>
  <li>Experiência confiável: seja na loja física ou online, garantimos segurança e transparência.</li>
</ul>
<br><br>
Venha nos conhecer
A Diamante Eletrônicos é mais do que uma loja: é um espaço de oportunidades, 
inovação e confiança. Seja online ou presencialmente, estamos prontos para recebê‑lo e ajudá‑lo a encontrar exatamente o que procura.
<br>

</section>
</div>
<br><br><br><br>
<!--RODAPE DE INFORMACOES-->
<footer class=" pt-5" style=" color: aliceblue;">
  <div class="container">
    <div class="row gy-4">


      <div class="col-md-2">
        <h5 class="mb-3">Categorias</h5>
        <ul class="list-unstyled">
       <?php 
         $UlCategorias = $conexao->prepare("SELECT * FROM categorias ORDER BY idCategoria DESC LIMIT 6");
         $UlCategorias->execute();
        while($ulCat = $UlCategorias->fetch(PDO::FETCH_ASSOC)){
        
      echo " <li><a href='#' class='text-decoration-none text-light'>".$ulCat['nomeCategoria']."</a></li>";
        }
       ?>
       
        </ul>
      </div>

      <div class="col-md-2">
        <h5 class="mb-3">Conta</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-decoration-none text-light">Conta</a></li>
          <li><a href="#" class="text-decoration-none text-light">Gerenciar conta</a></li>
          <li><a href="#" class="text-decoration-none text-light">Pedidos & Devoluções</a></li>
 
        </ul>
      </div>

      <div class="col-md-3">
        <h5 class="mb-3">Contactos</h5>
        <ul class="list-unstyled">
          <a class="text-decoration-none text-light d-flex text-center" href="https://wa.me/244921452476"><i class="bi bi-whatsapp"></i> 921 452 476
           </a>
          <li>
          </li>
          <li><a href="https://www.instagram.com/tv_vendasdmt/" target="_blank" class="text-decoration-none text-light"><i class="bi bi-instagram"></i> TV Vendas DMT</a>
          </li>
          <li><a href="https://www.facebook.com/profile.php?id=61582805027558" target="_blank" class="text-decoration-none text-light"><i class="bi bi-facebook"></i> TV Vendas</a>
          </li>
          <li><a href="https://www.tiktok.com/@vendasonline827" target="_blank" class="text-decoration-none text-light"><i class="bi bi-tiktok"></i> Vendas Online</a>
          </li>
        </ul>
      </div>

    </div>

    <hr class="my-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
      <p class="mb-2 mb-md-0">© O Mercado 2025. Todos os direitos reservados.</p>
      </div>
    </div>
  </div>
</footer>


<!-- Offcanvas do carrinho -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCarrinho">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Carrinho de Compras</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-group mb-3" id="carrinhoItens"></ul>
    <div class="d-flex justify-content-between fw-bold">
      <span>Total:</span>
      <span id="carrinhoTotal">0.00 Kz</span>
    </div>

    <form id="formFinalizar" method="post" action="finalizar.php">
      <input type="hidden" name="carrinho_json" id="carrinho_json">
      <input type="hidden" name="acao" id="acao">

      <div class="d-flex gap-2 mt-3">
        <button type="button" class="btn btn-danger w-50" onclick="esvaziarCarrinho()">Esvaziar Carrinho</button>
        <button type="submit" class="btn btn-success w-50" onclick="finalizarCompra()">Finalizar Compra</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/acoes-carrinho.js"></script>
</body>


<style>
  .navbar { 
display: flex;
}
 .navhead{ 
  justify-content: space-between;
    display: flex;  
  padding: 14px;
  }
 .navhead .logo{ 
   display: flex;
   align-items: center;
  }
  .navhead .logo h1{ 
    font-size: 28px;
    text-transform: capitalize;
  }
  .navhead ul{ 
    align-items: center;
    display: flex;
    list-style: none;
  }
  .navhead ul li{
    margin: 0 0.9rem; 
  }
/* Fundo da section */
.brandup {
  position: relative;
  background-image: url("files/LOGODIAMANTE.png");
  background-size: cover;
  background-position: center;
  min-height: 510px;
  padding: 5rem 0;
  color: #fff;
  z-index: 0;
}

/* Gradiente cobrindo toda a section */
.brandup::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(0,0,0,0.55), rgba(0,0,0,0.2));
  z-index: 1;
}

/* Conteúdo acima do gradiente */
.brandup .container {
  position: relative;
  padding-top: 5%;
  z-index: 2;
}
@media (max-width: 1000px){
 .categorias{

  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center; text-align: center;
 }
 h1{ 
  text-align: center;
  margin-left: -1.2rem;
 }
#navbarConteudo{
 text-align: center;
}
#itensadireita{
  display: flex;
}
/* LOGO DE MARKAS  */

  #mega-div #logos{ 
  display:flex; flex-direction: column;
   align-items: center;
    text-align: center; 
    
  }
  #mega-div #logos img{ 
  width: 95%;
    margin: 0 0.9rem;
  
  }
  }
</style>
</html>