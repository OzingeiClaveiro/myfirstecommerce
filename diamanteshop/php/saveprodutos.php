<?php 

 include_once("usersession.php");
 if (isset($_POST['CadastrarProduto'])) {
    # Saving all the datas of the product
$nomeProduto   = $_REQUEST['nomeProduto'];
$marcaProduto  = $_REQUEST['marcaProduto'];
$modeloroduto   = $_REQUEST['modeloroduto'];
$descricaoProduto   = $_REQUEST['descricaoProduto'];
$qtdProduto    = $_REQUEST['qtdProduto'];

$precoVenda    = $_REQUEST['precoprduto'];
$cateProduto   = $_REQUEST['idCategoria'];
$SubcateProduto   = isset($_REQUEST['idSubCategoria'])?$_REQUEST['idSubCategoria'] : null;
$StockProdutos  = $_REQUEST['StockProdutos'];

 try {
if (isset($_FILES['fotoProduto'])) {
 $fotoProduto = "../uploads/".$_FILES['fotoProduto']['name'];
              move_uploaded_file($_FILES['fotoProduto']['tmp_name'],$fotoProduto );
}else{$fotoProduto = "";
echo "zBad";
}

 $savingProdut = "INSERT INTO produtos(nomeProduto,modeloProduto,marcaProduto,precoProduto,descricaoProduto,quantidadeEmStock,TipoDeStock,idCategoria,
 idSubCategoria,imagemProduto) VALUES(?,?,?,?,?,?,?,?,?,?)";
    $executar = $conexao->prepare($savingProdut); 
  

if ($executar->execute([$nomeProduto,$modeloroduto,$marcaProduto,$precoVenda,$descricaoProduto,$qtdProduto,$StockProdutos,$cateProduto,
                        $SubcateProduto,$fotoProduto])) {

echo "<script> alert('Produto Adicionado com Sucesso!'); window.location.href= '../RTL/Estoques/CadastrarProdutos.php'; </script>";

      
    }



  } catch (\PDOException $e) {
   die("FALHA AO SALVAR PRODUTO DEVIDO : ".$e->getMessage());
  }
 }
?>