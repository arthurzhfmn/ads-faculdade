<?php
session_start();
require_once "functions.php";

$produtos = buscarProdutos($conexao);
$categorias = buscarCategorias($conexao);

$categoriaSelecionada = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT);
if (!empty($categoriaSelecionada)) {
    $produtos = array_filter($produtos, function ($produto) use ($categoriaSelecionada) {
        return (int)$produto['id_categoria'] === $categoriaSelecionada;
    });
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container mt-4 mb-5">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h1 class="mb-1">Produtos Disponíveis</h1>
                <p class="text-muted mb-0">
                    <?php if (isset($_SESSION['ativa']) && !empty($_SESSION['nome'])): ?>
                        Olá, <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong>!
                    <?php else: ?>
                        Explore nosso catálogo de produtos.
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <?php if (isset($_SESSION['ativa']) && $_SESSION['nivel'] === 'admin'): ?>
                    <a href="admin.php" class="btn btn-dark me-2">Painel Admin</a>
                    <a href="logout.php" class="btn btn-outline-danger">Sair</a>
                <?php elseif (isset($_SESSION['ativa'])): ?>
                    <a href="logout.php" class="btn btn-outline-danger">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Entrar</a>
                <?php endif; ?>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-4">
                <form method="get" class="d-flex gap-2">
                    <select name="categoria" class="form-select">
                        <option value="">Todas as categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($categoriaSelecionada === (int)$cat['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                </form>
            </div>
        </div>

        <?php if (empty($produtos)): ?>
            <div class="alert alert-info">Nenhum produto encontrado para essa seleção.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($produtos as $produto): ?>
                    <?php
                    $temImagem = !empty($produto['imagem']) && file_exists(__DIR__ . '/uploads/' . $produto['imagem']);
                    ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <?php if ($temImagem): ?>
                                <img src="uploads/<?php echo htmlspecialchars($produto['imagem']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>" style="height: 220px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary align-self-start mb-2">
                                    <?php echo htmlspecialchars($produto['nome_categoria']); ?>
                                </span>
                                <h5 class="card-title"><?php echo htmlspecialchars($produto['nome']); ?></h5>
                                <p class="card-text text-muted flex-grow-1">
                                    <?php echo htmlspecialchars($produto['descricao']); ?>
                                </p>
                                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                                    <strong class="text-success fs-5">
                                        R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                                    </strong>
                                    <small class="text-muted">
                                        <?php
                                        $data = date_create($produto['data']);
                                        echo date_format($data, "d/m/Y");
                                        ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>