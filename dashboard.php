<?php
require_once 'config.php';
verificarAutenticacao();

if (isset($_POST['delete_id'])) {
    $id_para_deletar = $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM livros WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id_para_deletar, $_SESSION['usuario_id']]);
    header("Location: dashboard.php?msg=deletado");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM livros WHERE usuario_id = ? ORDER BY criado_em DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$livros = $stmt->fetchAll();

$modo_relatorio = isset($_GET['relatorio']) && $_GET['relatorio'] == '1';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            .card { border: none !important; box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse; }
            th, td { border: 1px solid #000 !important; padding: 8px; }
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
        <div class="container">
            <a class="navbar-brand" href="#">📚 Biblioteca de <?php echo h($_SESSION['usuario_nome']); ?></a>
            <div class="d-flex">
                <a href="?logout=true" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2>Meus Livros</h2>
            <div>
                <button onclick="window.print()" class="btn btn-secondary me-2">🖨️ Gerar Relatório (PDF)</button>
                <a href="livro_form.php" class="btn btn-success">+ Novo Livro</a>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deletado'): ?>
            <div class="alert alert-warning no-print">Livro removido com sucesso.</div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <?php if (count($livros) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Gênero</th>
                                <th>Status</th>
                                <th class="no-print text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($livros as $livro): ?>
                            <tr>
                                <td><strong><?php echo h($livro['titulo']); ?></strong></td>
                                <td><?php echo h($livro['autor']); ?></td>
                                <td><?php echo h($livro['genero']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $livro['status'] == 'Lido' ? 'success' : ($livro['status'] == 'Lendo' ? 'warning' : 'secondary'); ?>">
                                        <?php echo h($livro['status']); ?>
                                    </span>
                                </td>
                                <td class="no-print text-end">
                                    <a href="livro_form.php?id=<?php echo $livro['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
                                    
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $livro['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-center text-muted my-5">Nenhum livro cadastrado ainda. Comece adicionando um!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>