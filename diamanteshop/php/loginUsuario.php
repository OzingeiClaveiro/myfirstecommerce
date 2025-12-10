 <?php 
session_start();
 if(isset($_POST['IniciarSessao'])) {

require_once 'Conexao.php';
$nomeUsuario = $_POST['NomeDeUsuario'];
$SenhaUsuario = $_POST['SenhaDeUsuario'];

// Preparar a consulta SQL para evitar SQL Injection
try {
    
    $verificarUsuario = $conexao->prepare("SELECT * FROM usuarios WHERE nomeUsuario LIKE :NomeDeUsuario");
    $verificarUsuario->bindParam(':NomeDeUsuario', $nomeUsuario);
    $verificarUsuario->execute();
    $usuario = $verificarUsuario->fetch(PDO::FETCH_ASSOC);
    
    if ($usuario && password_verify($SenhaUsuario, $usuario['senhaUsuario'])) {
        
        $_SESSION['idUser'] = $usuario['idUsuario'];
        $_SESSION['nomeUser'] = $usuario['nomeUsuario'];
        $_SESSION['nivelAcesso'] = $usuario['nivelAcesso'];
        
        switch ($usuario['nivelAcesso']) {
            case 'Administrador':
                echo "<script> alert('Seja Bem-Vindo de Volta!'); window.location.href='../RTL/Administracao/index.php'; </script>";
                break;
                case 'Cliente':
                    echo "<script> alert('Not Authorized!'); window.location.href='../index.php'; </script>";
                    break;
                    default:
                    echo "<script> alert('Nivel de acesso não especificado'); window.location.href='../index.php'; </script>";
                    break;
                }
                exit();
            }else {
                echo "<script> alert('Senha Incorrecta!'); window.location.href = '../index.php';</script>";
     
            }
        } catch (\PDOException $e) {
         die (" Falha Inesperada ao Validar" . $e->getMessage());
        }

}
?>