<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
      max-width: 600px; /* largura aumentada */
      width: 100%;
    }

    .login-card h4 {
      font-weight: 600;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid #eee;
      padding-bottom: .75rem;
      text-align: center;
    }

    .form-control {
      border-radius: 10px;
      background: #f5f3ed;
      border: 1px solid #e0ded8;
      height: 50px;
    }

    .btn-login {
      background: #1f3a37;
      color: #fff;
      border-radius: 30px;
      height: 50px;
      font-size: 1rem;
      width: 100%;
    }

    .btn-login:hover {
      background: #264642;
    }

    .form-row-top {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .form-row-top .form-control {
      width: 100%;
    }

    .form-row-bottom {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 1.5rem;
    }

    .form-row-bottom .form-control {
      width: 50%; /* metade do card */
    }

    @media (max-width: 576px) {
      .form-row-top {
        flex-direction: column;
      }

      .form-row-bottom {
        justify-content: center;
      }

      .form-row-bottom .form-control {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h4>Criar Conta</h4>
    <form action="php/SalvarUsuario.php" method="post">

      <!-- Linha de cima: Nome e Email (50% cada) -->
      <div class="form-row-top">
        <input type="text" class="form-control" name="NomeUsuario" placeholder="Nome" required>
        <input type="email" class="form-control" name="EmailUsuario" placeholder="Email"required>
      </div>

      <!-- Linha de baixo: Senha (50% alinhado à direita) -->
      <div class="form-row-bottom">
        <input type="password" class="form-control" name="SenhaUsuario" placeholder="Senha"required>
      </div>

      <!-- Botão -->
      <button type="submit" class="btn btn-login" name="CriarConta">Cadastrar</button>

    </form>
  </div>

</body>
</html>
