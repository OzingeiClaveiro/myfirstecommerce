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

<br>
<!-- Produtos -->
<div class="container py-5">
  <h2 class="text-center mb-4">PRODUTOS DA CATEGORIA </h2>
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

    <!-- Modal Ver mais (responsivo) -->
<div class="modal fade" id="produtoModal<?= $i ?>" tabindex="-1" aria-hidden="true">
  <!-- modal-fullscreen-sm-down => fullscreen em telas pequenas; modal-lg para larguras maiores -->
  <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold"><?= htmlspecialchars($p['nomeProduto']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <div class="container-fluid">
          <div class="row g-3">
            <!-- Imagem: ocupa toda a largura em xs, 5/12 em md+ -->
            <div class="col-12 col-md-5 d-flex align-items-center justify-content-center">
              <img 
                src="<?= htmlspecialchars($urlImagem) ?>"?w=600" 
                alt="<?= htmlspecialchars($p['nomeProduto']) ?>" 
                class="img-fluid rounded" 
                style="max-height:60vh; object-fit:contain;"
              >
            </div>

            <!-- Conteúdo: empilha abaixo em xs, ao lado em md+ -->
            <div class="col-12 col-md-7">
              <h4 class="fw-bold mb-2"><?= htmlspecialchars($p['nomeProduto']) ?></h4>

            <p class="d-flex" style="align-items: center;"><strong style=" background-color: #fff; color: black; font-size: 16px; text-align: left; text-transform: capitalize;">Marca:</strong> <?= htmlspecialchars($p['Marca']) ?></p>

              <p class="h4 text-success mb-3"><?= number_format($p['precoVenda'], 2, ',', '.') ?> Kz</p>

              <!-- Controle de quantidade + botão adicionar -->
              <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 mb-3">
                <div class="input-group" style="width:140px;">
                  <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty(this)">&minus;</button>
                  <input id="qty<?= $i ?>" type="number" class="form-control text-center" min="1" value="1" aria-label="Quantidade">
                  <button class="btn btn-outline-secondary" type="button" onclick="increaseQty(this)">&plus;</button>
                </div>

         <button 
  class="btn btn-success"
  onclick="addCarrinho(<?= $p['idProduto'] ?>, '<?= addslashes(htmlspecialchars($p['nomeProduto'])) ?>', <?= $p['precoVenda'] ?>, document.getElementById('qty<?= $i ?>').value)"
>
  Adicionar ao Carrinho
</button>

              </div>

              <!-- Descrição curta (opcional) -->
              <?php if (!empty($p['descricao'])): ?>
                <div class="mb-3">
                  <h6 class="mb-1">Descrição</h6>
                  <p class="small text-muted mb-0"><?= nl2br(htmlspecialchars($p['descricao'])) ?></p>
                </div>
              <?php endif; ?>

              <!-- Lugar para comentários/extras -->
              <div class="mt-3">
                <!-- exemplo: link para avaliações ou outras ações -->
              </div>
            </div>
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