<!DOCTYPE html>
<html lang="pt">
<head>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-LBG60Y4JCW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-LBG60Y4JCW');
</script>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O Mercado WebStore</title>
    <link rel="shortcut icon" href="diamanteshop/files/LOGODIAMANTE.png" type="image/x-icon">
    <link rel="stylesheet" href="diamanteshop/dist/css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require "diamanteshop/php/Conexao.php";

// Listando categorias
$selecionarCategorias = "SELECT * FROM categorias WHERE idLoja = 3 ORDER BY idCategoria ASC";
$stmt = $conexao->query($selecionarCategorias);

// Listando produtos
$listingProdutos = $conexao->prepare("SELECT * FROM produtos WHERE idLoja = 3 AND idProduto IN(134,135,136) ORDER BY idProduto ASC LIMIT 5");
$listingProdutos->execute();
?>

<body>
    <main class="corp-introducing">
        <!-- NAVBAR E ULs   LINKS PARA ACEDER AS PÁGINAS-->
        <!--início da nav-->
<header class="navhead">
  <div class="logo">
    <img src="diamanteshop/files/LOGODIAMANTE.png" alt="" height="65px">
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
.modal-content {
  border-radius: 12px;
  overflow: hidden;
}

.modal-header {
  background: #f8f9fa;
}

.modal-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #222;
}

.text-success {
  color: #28a745 !important;
}

.btn-success {
  background: #25d366; /* verde WhatsApp */
  border: none;
  transition: 0.3s;
}
.btn-success:hover {
  background: #1ebe5d;
}

.input-group .btn {
  font-weight: bold;
  border-radius: 6px;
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
            <li  id="drop"><a class="dropdown-item" href="diamanteshop/produtos.php?idMenu=<?=$c['idCategoria'] ?>"><?= htmlspecialchars($c['nomeCategoria']) ?></a></li>

          <?php endwhile; ?>
           
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">
            <i class="bi bi-ui-checks-grid"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="diamanteshop/AboutUs.php">
            <i class="bi bi-shop"></i>
            Sobre Nós
          </a>
        </li>
     
       <li class="nav-item">
          <a class="nav-link" href="diamanteshop/login.php">
            <i class="bi bi-person-fill"></i>
           Iniciar Sessão
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="diamanteshop/CadastrarUsuario.php">
            <i class="bi bi-person-plus"></i>
         Cadastrar-se
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        
        <!--fim da nav--> 
<!-- INÍCIO DO CARROSSEL -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" 
     style="background-color: gainsboro; text-align: center;">

  <!-- Indicadores (bolinhas) -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner d-flex align-items-center" style="height: 700px; width: 95%" >
    <div class="carousel-item active">
      <img src="diamanteshop/files/Gemini_Generated_Image_h1r59sh1r59sh1r5.png" class="d-block mx-auto" style="height: 700px;
                                                                         width:95%; object-fit: contain;" alt="...">
    </div>
    <div class="carousel-item">
      <img src="diamanteshop/files/Gemini_Generated_Image_rc4qw5rc4qw5rc4q.png" class="d-block mx-auto" style="height: 700px; width:95%; object-fit: contain;" alt="...">
    </div>
    <div class="carousel-item">
      <img src="diamanteshop/files/Design sem nome.jpg" class="d-block mx-auto" style="height: 700px; width:95%; object-fit: contain;" alt="...">
    </div>
  </div>

  <!-- Controles (setas) -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
    <span class="visually-hidden">Próximo</span>
  </button>
</div>
<!-- FIM DO CARROSSEL -->


 <section class="py-4 border-top">
  <div class="container">
    <div class="row text-center">
      
      <div class="col-md-3 mb-3">
        <div class="card border-0">
          <div class="card-body">
            <i class="bi bi-truck display-6 mb-2"></i>
            <h6 class="fw-bold">Serviço de Entregas</h6>
            <p class="text-muted small mb-0">Cuidamos de entregar a sua encomenda num raio 50km</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card border-0">
          <div class="card-body">
            <i class="bi bi-arrow-counterclockwise display-6 mb-2"></i>
            <h6 class="fw-bold">Devoluções</h6>
            <p class="text-muted small mb-0">A nossa equipa está atenta a qualquer reclamações dos nossos clientes, para garantir as sua máxima satisfação</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card border-0">
          <div class="card-body">
            <i class="bi bi-shop display-6 mb-2"></i>
            <h6 class="fw-bold">Retirada Local</h6>
            <p class="text-muted small mb-0">Pode Levantar as suas encomendas diretamente pela nossa loja</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card border-0">
          <div class="card-body">
            <i class="bi bi-calendar-check display-6 mb-2"></i>
            <h6 class="fw-bold">Agendamento de Entregas</h6>
            <p class="text-muted small mb-0">Podes marcar pelo nosso site o dia ou horário de entrega de sua perfência</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

 
<!-- FIM DOS CARDS O«HORIZONTAIS-->

</main>

<br>
<!-- Produtos -->
<div class="container py-5">
  <h2 class="text-center mb-4">Os Destasques da Semana</h2>
  <div class="row justify-content-center">
    <?php $i=0; while ($p = $listingProdutos->fetch(PDO::FETCH_ASSOC)): 
 
$imagem = $p['imagemProduto'];

// remove "../" do início
$imagem = preg_replace('#^\.\./#', '', $imagem);

// monta a URL correta
$urlImagem = "https://interstock.kesug.com/SistemaDeGestãoDeStockExpanded/" . $imagem;
?>
      <div class="card shadow product-card m-2" style="width:15rem;">
<img src="<?= htmlspecialchars($urlImagem) ?>" class="card-img-top"  alt="Produto"  style="height:150px;"  onerror="this.src='img/no-image.png';">

        <div class="card-body text-center">
          <h5 class="card-title"><?= htmlspecialchars($p['nomeProduto']) ?></h5>
          <p class="text-muted"><?= number_format($p['precoVenda'], 2, ',', '.') ?> Kz</p>
  <button class="btn btn-sm btn-success add-carrinho"
        data-id="<?= (int)$p['idProduto'] ?>"
        data-name="<?= htmlspecialchars($p['nomeProduto'], ENT_QUOTES) ?>"
        data-price="<?= (float)$p['precoVenda'] ?>">
  <i class="bi bi-cart"></i>
</button>
<script>
document.querySelectorAll('.add-carrinho').forEach(btn => {
  btn.addEventListener('click', () => {
    // se já está desabilitado, ignora
    if (btn.disabled) return;

    const idProduto    = parseInt(btn.dataset.id, 10);
    const nomeProduto  = btn.dataset.name;
    const precoProduto = parseFloat(btn.dataset.price);

    addCarrinho(idProduto, nomeProduto, precoProduto);

    // bloqueia cliques repetidos
    btn.disabled = true;

    // troca o ícone
    const icon = btn.querySelector('i');
    if (icon) {
      icon.classList.remove('bi-cart');
      icon.classList.add('bi-check');
    }

    setTimeout(() => {
      if (icon) {
        icon.classList.remove('bi-check');
        icon.classList.add('bi-cart');
      }
      btn.disabled = false; // libera novamente
    }, 2000);
  });
});

</script>
          <button class="btn btn-sm btn-primary">
            <i class="bi bi-eye" data-bs-toggle="modal" 
          data-bs-target="#produtoModal<?= $i ?>"></i>
          </button>
          <button class="btn btn-sm btn-warning">
            <i class="bi bi-star"  data-bs-toggle="modal" 
          data-bs-target="#avaliarModal<?= $i ?>"></i>
          </button>
        </div>
      </div>

 <div class="modal fade" id="produtoModal<?= $i ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content rounded-4 shadow-lg">

      <!-- Cabeçalho -->
      <div class="modal-header border-0 bg-light">
        <h5 class="modal-title fw-bold text-uppercase text-dark">
          <?= htmlspecialchars($p['nomeProduto']) ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <!-- Corpo -->
      <div class="modal-body">
        <div class="row g-4 align-items-center">

          <!-- Imagem -->
          <div class="col-12 col-md-5 text-center">
            <img 
              src="<?= htmlspecialchars($urlImagem) ?>?w=600" 
              alt="<?= htmlspecialchars($p['nomeProduto']) ?>" 
              class="img-fluid rounded shadow-sm" 
              style="max-height:60vh; object-fit:contain; background:#fff; padding:10px;"
              onerror="this.src='img/no-image.png';"
            >
          </div>

          <!-- Conteúdo -->
          <div class="col-12 col-md-7">

            <!-- Marca -->
            <p class="d-flex align-items-center mb-2">
              <span class="fw-bold me-2">Marca:</span> 
              <span><?= htmlspecialchars($p['Marca']) ?></span>
            </p>

            <!-- Preço -->
            <p class="h4 text-success fw-bold mb-3">
              <?= number_format($p['precoVenda'], 2, ',', '.') ?> Kz
              <span class="badge bg-danger ms-2">Promoção</span>
            </p>

       

            <!-- Controle de quantidade + botão -->
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
              <div class="input-group" style="width:140px;">
                <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty(this)">&minus;</button>
                <input id="qty<?= $i ?>" type="number" class="form-control text-center" min="1" value="1" aria-label="Quantidade">
                <button class="btn btn-outline-secondary" type="button" onclick="increaseQty(this)">&plus;</button>
              </div>

              <button 
                class="btn btn-success fw-bold flex-fill"
                onclick="addCarrinho(<?= $p['idProduto'] ?>, '<?= addslashes(htmlspecialchars($p['nomeProduto'])) ?>', <?= $p['precoVenda'] ?>, document.getElementById('qty<?= $i ?>').value)"
              >
                <i class="bi bi-cart-plus"></i> Comprar Agora
              </button>
            </div>
              <br><br>
     <!-- Descrição -->
            <?php if (!empty($p['descricao'])): ?>
              <p class="text-muted mb-3" style="font-size: 17px;"><?= nl2br(htmlspecialchars($p['descricao'])) ?></p>
            <?php else: ?>
              <p class="text-muted mb-3">Produto de alta qualidade, ideal para o seu dia a dia.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Funções JS pequenas para o +/- (coloque antes do </body>) -->
<script>
function increaseQty(btn){
  const input = btn.parentElement.querySelector('input[type="number"]');
  if (input) input.stepUp();
}
function decreaseQty(btn){
  const input = btn.parentElement.querySelector('input[type="number"]');
  if (input && +input.value > +input.min) input.stepDown();
}
</script>

 <!-- Modal Avaliar -->
<div class="modal fade" id="avaliarModal<?= $i ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="php/classificar.php" method="post" class="needs-validation" novalidate>
        <!-- Cabeçalho -->
        <div class="modal-header bg-warning text-dark rounded-top-4">
          <h5 class="modal-title fw-bold">
            Avaliar: <?= htmlspecialchars($p['nomeProduto']) ?>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>

        <!-- Corpo -->
        <div class="modal-body p-4">
          <!-- Campo Comentário -->
          <div class="mb-4">
            <label for="comentario<?= $i ?>" class="form-label fw-semibold">Comentário</label>
            <textarea 
              class="form-control rounded-3 border-2" 
              id="comentario<?= $i ?>" 
              name="textocomentario" 
              rows="4" 
              placeholder="Escreva aqui a sua opinião sobre o produto..."
              required
            ></textarea>
            <div class="invalid-feedback">Por favor escreva o seu comentário.</div>
          </div>

          <!-- Campo Classificação com estrelas -->
          <div class="mb-4">
            <label class="form-label fw-semibold d-block mb-2">Classificação</label>
            <div class="star-rating fs-3 text-warning">
        
              <i class="bi bi-star"  data-value="Muito Mau"></i>
              <i class="bi bi-star"  data-value="Mau"></i>
              <i class="bi bi-star"  data-value="Bom"></i>
              <i class="bi bi-star"  data-value="Muito Bom"></i>
              <i class="bi bi-star"  data-value="Excelente"></i>
            </div>
            <!-- Campo oculto que será enviado -->
            <input type="hidden" name="classificacao" id="classificacaoValor<?= $i ?>" required>
            <div class="invalid-feedback">Por favor selecione uma classificação.</div>
          </div>

          <!-- IDs ocultos -->
          <input type="hidden" name="idProduto" value="<?= $p['idProduto'] ?>">
          <input type="hidden" name="idUsuario" value="<?= $_SESSION['id_usuario'] ?? '' ?>">
        </div>

        <!-- Rodapé -->
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning text-dark fw-semibold rounded-3 px-4" name="Avaliar">
            Enviar Avaliação
          </button>
        </div>
      </form>
    </div>
  </div>
  <br>
</div>

<?php 
$i++;
endwhile; 
?>
      </div>
<br><br><br><br>
<!--RODAPE DE INFORMACOES-->
<footer
   style="
  background-color: rgba(5, 92, 127, 1);" class=" pt-5" style=" color: aliceblue;">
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
          <a class="text-decoration-none text-light d-flex text-center" href="https://wa.me/244921452476"><i class="bi bi-whatsapp"></i>   921 452 476
           </a>
          <li>
          </li>
          <li><a href="https://www.instagram.com/tv_vendasdmt/" target="_blank" class="text-decoration-none text-light"><i class="bi bi-instagram"></i>   TV Vendas DMT</a>
          </li>
          <li><a href="https://www.facebook.com/profile.php?id=61582805027558" target="_blank" class="text-decoration-none text-light"><i class="bi bi-facebook"></i>   TV Vendas</a>
          </li>
          <li><a href="https://www.tiktok.com/@vendasonline827" target="_blank" class="text-decoration-none text-light"><i class="bi bi-tiktok"></i>    Vendas Online</a>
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

    <form id="formFinalizar" method="post" action="diamanteshop/finalizar.php">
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
<script src="diamanteshop/dist/js/acoes-carrinho.js"></script>
</body>


<style>
  .navbar { 
display: flex; flex-direction: column;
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
/* LOGO DE MARKAS */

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