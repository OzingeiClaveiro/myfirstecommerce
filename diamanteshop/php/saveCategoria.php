<?php 

require_once "Conexao.php";

// =====================
// Salvar Produto
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Upload da Imagem

   $imagePath = null;
    if (!empty($_FILES['fotoCategoria']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imagePath = $targetDir . basename($_FILES['fotoCategoria']['name']);
        move_uploaded_file($_FILES['fotoCategoria']['tmp_name'], $imagePath);
    }else {
        echo "<div class='alert alert-danger'>Erro ao mover o arquivo de imagem.</div>";
    }

    // Preparar Query
    $stmt = $conexao->prepare("INSERT INTO categorias 
        (nomeCategoria, DescricaoCategoria, logoCategoria)
        VALUES (:nomeCategoria, :DescricaoCategoria, :fotoCategoria)");

    // Executar
    $stmt->execute([
        ':nomeCategoria' => $_POST['nomeCategoria'],
        ':DescricaoCategoria' => $_POST['DescricaoCategoria'],
        ':fotoCategoria' => $imagePath,
    ]);

    echo "<script> alert('Categoria Criada com Sucesso!'); window.location.href= '../RTL/Administracao/CadastrarFornecedor.php'; </script>";
}

?>