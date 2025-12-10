<?php
session_start();
require_once 'php/Conexao.php';

// Recupera carrinho da sessão (se existir)
$carrinho = $_SESSION['carrinho_temp'] ?? [];

// Prepara JSON do carrinho para o campo hidden
$carrinho_json = json_encode($carrinho);

if (isset($_POST['login'])) {
    $nomeUsuario  = $_POST['NomeDeUsuario'];
    $SenhaUsuario = $_POST['SenhaDeUsuario'];

    try {
        $verificarUsuario = $conexao->prepare("
            SELECT * FROM cliente 
            WHERE nomeCliente = :NomeDeUsuario OR email = :NomeDeUsuario
        ");
        $verificarUsuario->bindParam(':NomeDeUsuario', $nomeUsuario);
        $verificarUsuario->execute();
        $usuario = $verificarUsuario->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($SenhaUsuario, $usuario['senha'])) {
            $_SESSION['id_usuario']   = $usuario['idCliente'];
            $_SESSION['nome_usuario'] = $usuario['nomeCliente'];
            $_SESSION['email_Usuario'] = $usuario['email'];

            // Se veio carrinho no POST, atualiza; senão mantém o que já estava na sessão
            if (!empty($_POST['carrinho_json'])) {
                $_SESSION['carrinho_temp'] = json_decode($_POST['carrinho_json'], true);
            } elseif (!isset($_SESSION['carrinho_temp'])) {
                $_SESSION['carrinho_temp'] = [];
            }

            header("Location: fincompra.php");
            exit;
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href = 'login.php';</script>";
            exit;
        }
    } catch (PDOException $e) {
        die("Erro ao validar: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
    <link rel="stylesheet" href="dist/css/index.css">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f7f7f2;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,.05);
      padding: 2.5rem;
      max-width: 420px;
      width: 100%;
    }
    .login-card h4 {
      font-weight: 600;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid #eee;
      padding-bottom: .75rem;
      text-align: center;
      text-transform: uppercase;
      color: #4e0a54ff;
    }
    .form-control {
      border-radius: 10px;
      background: #f5f3ed;
      border: 1px solid #e0ded8;
      height: 50px;
      color: #4e0a54ff;
    }
    .btn-login {
      background: #4e0a54ff;
      color: #fff;
      border-radius: 30px;
      height: 50px;
      font-size: 1rem;
      width: 100%;
    }
    .btn-login:hover {
      background: #d02eceff;
    }
    .forgot-link {
      text-decoration: none;
      color: #d02eceff;
      font-size: 1rem;
    }
    .forgot-link:hover {
      text-decoration: underline;
    }
    .password-wrapper {
      position: relative;
    }
    .toggle-password {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      border: none;
      background: none;
      cursor: pointer;
      color: #555;
      font-size: 1.2rem;
    }
  </style>
</head>

<body>

  <div class="login-card">
    <h4>Entrar</h4>
    <form method="POST" action="login.php">
      <!-- Campo hidden com carrinho -->
      <input type="hidden" name="carrinho_json" value='<?php echo htmlspecialchars($carrinho_json, ENT_QUOTES); ?>'>

      <!-- Username -->
      <div class="mb-3">
        <label class="form-label">Nome Ou Email <span class="text-danger">*</span></label>
        <input type="text" name="NomeDeUsuario" class="form-control" placeholder="Digite seu usuário ou email" required>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label class="form-label">Password <span class="text-danger">*</span></label>
        <div class="password-wrapper">
          <input type="password" name="SenhaDeUsuario" class="form-control" id="password" placeholder="Digite sua senha" required>
          <button type="button" class="toggle-password" id="togglePassword">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <!-- Remember + forgot -->
      <div class="d-flex justify-content-between align-items-center mb-4">
     
        <a href="../index.php" class="forgot-link">
          <i class="bi bi-control"></i>  
        Pagina Inicial</a>
        <a href="CadastrarUsuario.php" class="forgot-link">
          <i class="bi bi-person-plus"></i>  
          Criar Conta</a>
        </div>

      <!-- Button -->
      <button type="submit" class="btn btn-login" name="login">Finalizar Compra</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);

      togglePassword.innerHTML = type === 'password'
        ? '<i class="bi bi-eye"></i>'
        : '<i class="bi bi-eye-slash"></i>';
    });
  </script>
</body>
</html>
