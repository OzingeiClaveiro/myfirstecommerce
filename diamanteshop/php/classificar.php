<?php 
include_once("Conexao.php");


  if (isset($_POST['Avaliar'])) {
    # code...

$TextoAvaliacao = $_POST['textocomentario'];
$raking = $_POST['classificacao'];
$idProduto = $_POST['idProduto'];
$idUsuario = $_POST['idUsuario'];

$verficandoUsuario = "SELECT * FROM usuarios WHERE idUsuario = ? ";
  $sqlPrepare = $conexao->prepare($verficandoUsuario); $sqlPrepare->execute($idUsuario);

if ($sqlPrepare->num_rows() > 0) {
    
    #SALVANDO A AVALIACAO
    $sqlQuery = $conexao->prepare("INSERT INTO comentarios(textoComentario,classificacao,idUsuario,idProduto)
                              VALUES(:textocomentario,:classificacao,:idProduto,:idUsuario)");
$sqlQuery->bindParam(":textocomentario",$TextoAvaliacao);           
$sqlQuery->bindParam(":classificacao",$raking);           
$sqlQuery->bindParam(":idProduto",$idProduto);           
$sqlQuery->bindParam(":idUsuario",$idUsuario); 
$sqlQuery->execute();

echo "<script> aler('Agradecemos pelo seu feedback 👌😁'); window.location.href='../index.php';</script>";
}else {
    
    echo "<script> aler('Entre na loja para Avaliar os Produtos!'); window.location.href='../index.php';</script>";
}
         
}

?>