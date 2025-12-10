<?php 
 include("usersession.php");
 require_once "Conexao.php";

 if (isset($_POST['addSubCategoria'])) {
    # RETIRANDO OS DADOS PARA A VENDA
 
#RECEBENDO OS DADOS DA VENDA
$idCategoria        =  $_POST['idCategoria'];
 $nomesbCategoria       = $_POST['nomeCategoria'];

try {
    #INSERINDO DADOS NO BANCO DE DADOS

$saveSubCategoria = $conexao->prepare("INSERT INTO subcategorias(nomeSubCategoria,idCategoria)
                                  VALUES(:nomeCategoria,:idCategoria)");
    $saveSubCategoria->bindParam(":nomeCategoria",$nomesbCategoria);
    $saveSubCategoria->bindParam(":idCategoria",$idCategoria);

    if ($saveSubCategoria->execute()) {
    echo "<script> alert('Categoria Criada com Sucesso!'); window.location.href= '../RTL/Administracao/subCategorias.php'; </script>";
  }


} catch (\PDOException $e) {
    die("Falha ao Registar Venda Devido a " .$e->getMessage());
}
 }        

?>