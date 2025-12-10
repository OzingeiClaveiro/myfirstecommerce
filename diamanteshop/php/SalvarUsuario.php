<?php 

    require_once "Conexao.php";

if (isset($_POST['CriarConta'])) {
    # SALVANDO DADOS DO USUÁRIO

$nomeUsuario  = $_POST['NomeUsuario'];
$emailUser      = $_POST['EmailUsuario'];
$senhaUser     = $_POST['SenhaUsuario'];


$senhaCripto = password_hash($senhaUser, PASSWORD_DEFAULT);
}
        try {
        
    # SAVING USER INFORMATION
    $SavingUsers = $conexao->prepare("INSERT INTO cliente(nomeCliente,email,senha) 
    VALUES(:nomeUsuario,:EmailUsuario,:SenhaUsuario)");
    $SavingUsers->bindParam(":nomeUsuario",$nomeUsuario);
    $SavingUsers->bindParam(":EmailUsuario",$emailUser);
    $SavingUsers->bindParam(":SenhaUsuario",$senhaCripto);

            $SavingUsers->execute();
echo "<script> alert('Conta Criada com Sucesso!'); window.location.href = '../login.php'; </script>";

  
    } catch (\PDOException $e) {
       print_r("Erro ao Salvar ".$e->getMessage());
    }
    ?>