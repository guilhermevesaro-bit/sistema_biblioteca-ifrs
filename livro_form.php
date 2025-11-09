<?php
require_once 'config.php';
verificarAutenticacao();

$id = $_GET['id'] ?? null;
$livro = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $_SESSION['usuario_id']]);
    $livro = $stmt->fetch();

    if (!$livro) {
        die("Livro não encontrado ou acesso negado.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $paginas = $_POST['paginas'];
    $status = $_POST['status'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE livros SET titulo=?, autor=?, genero=?, paginas=?, status=? WHERE id=? AND usuario_id=?");
        $stmt->execute([$titulo, $autor, $genero, $paginas, $status, $id, $_SESSION['usuario_id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO livros (usuario_id, titulo, autor, genero, paginas, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['usuario_id'], $titulo, $autor, $genero, $paginas, $status]);
    }
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Editar' : 'Novo'; ?> Livro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card">
            <div class="card-header">
                <h4><?php echo $id ? 'Editar Livro' : 'Cadastrar Novo Livro'; ?></h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Título do Livro *</label>
                        <input type="text" name="titulo" class="form-control" required 
                               value="<?php echo $livro ? h($livro['titulo']) : ''; ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Autor *</label>
                            <input type="text" name="autor" class="form-control" required
                                   value="<?php echo $livro ? h($livro['autor']) : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gênero</label>
                            <input type="text" name="genero" class="form-control"
                                   value="<?php echo $livro ? h($livro['genero']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Número de Páginas</label>
                            <input type="number" name="paginas" class="form-control"
                                   value="<?php echo $livro ? h($livro['paginas']) : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status de Leitura</label>
                            <select name="status" class="form-select">
                                <option value="Quero Ler" <?php echo ($livro && $livro['status'] == 'Quero Ler') ? 'selected' : ''; ?>>Quero Ler</option>
                                <option value="Lendo" <?php echo ($livro && $livro['status'] == 'Lendo') ? 'selected' : ''; ?>>Lendo</option>
                                <option value="Lido" <?php echo ($livro && $livro['status'] == 'Lido') ? 'selected' : ''; ?>>Lido</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>