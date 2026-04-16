<?php
// =======================
// CONEXÃO
// =======================
$conexao = new PDO("mysql:host=localhost;dbname=facasbrazao", "root", "");


// =======================
// CREATE
// =======================
if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO produtos (nome, categoria, preco, descricao) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$nome, $categoria, $preco, $descricao]);

    header("Location: index.php?msg=cadastrado");
    exit;
}


// =======================
// DELETE
// =======================
if (isset($_POST['excluir'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM produtos WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php?msg=excluido");
    exit;
}


// =======================
// EDITAR (BUSCAR)
// =======================
$produtoParaEditar = null;

if (isset($_GET['editar'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM produtos WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);

    $produtoParaEditar = $stmt->fetch();
}


// =======================
// UPDATE
// =======================
if (isset($_POST['atualizar'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];

    $sql = "UPDATE produtos SET nome=?, categoria=?, preco=?, descricao=? WHERE id=?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$nome, $categoria, $preco, $descricao, $id]);

    header("Location: index.php?msg=atualizado");
    exit;
}


// =======================
// READ
// =======================
$sql = "SELECT * FROM produtos";
$resultado = $conexao->query($sql);
$listaDeProdutos = $resultado->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Facas Brazao</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>🔥 Facas Brazao</h1>

<!-- ALERTAS -->
<?php if (isset($_GET['msg'])): ?>

    <?php if ($_GET['msg'] == 'cadastrado'): ?>
        <div class="alert sucesso">Produto cadastrado com sucesso!</div>
    <?php endif; ?>

    <?php if ($_GET['msg'] == 'excluido'): ?>
        <div class="alert erro">Produto excluído com sucesso!</div>
    <?php endif; ?>

    <?php if ($_GET['msg'] == 'atualizado'): ?>
        <div class="alert sucesso">Produto atualizado com sucesso!</div>
    <?php endif; ?>

<?php endif; ?>


<!-- EDITAR -->
<?php if ($produtoParaEditar): ?>
<h2>Editar Produto</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $produtoParaEditar['id']; ?>">

    <input type="text" name="nome" value="<?php echo $produtoParaEditar['nome']; ?>">
    <input type="text" name="categoria" value="<?php echo $produtoParaEditar['categoria']; ?>">
    <input type="number" step="0.01" name="preco" value="<?php echo $produtoParaEditar['preco']; ?>">
    <textarea name="descricao"><?php echo $produtoParaEditar['descricao']; ?></textarea>

    <button type="submit" name="atualizar" class="btn-editar">Atualizar</button>
</form>
<?php endif; ?>


<!-- CADASTRAR -->
<h2>Cadastrar Produto</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome">
    <input type="text" name="categoria" placeholder="Categoria">
    <input type="number" step="0.01" name="preco" placeholder="Preço">
    <textarea name="descricao" placeholder="Descrição"></textarea>

    <button type="submit" name="cadastrar" class="btn-cadastrar">Cadastrar</button>
</form>

<hr>

<!-- LISTA -->
<h2>Produtos cadastrados</h2>

<?php foreach ($listaDeProdutos as $produto): ?>

<div class="produto">
    <strong>Nome:</strong> <?php echo $produto['nome']; ?><br>
    <strong>Categoria:</strong> <?php echo $produto['categoria']; ?><br>
    <strong>Preço:</strong> R$ <?php echo $produto['preco']; ?>

    <div class="botoes">
        <!-- EXCLUIR -->
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
            <button type="submit" name="excluir" class="btn-excluir">Excluir</button>
        </form>

        <!-- EDITAR -->
        <form method="GET">
            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
            <button type="submit" name="editar" class="btn-editar">Editar</button>
        </form>
    </div>
</div>

<?php endforeach; ?>

<!-- SCRIPT PARA SUMIR ALERT -->
<script>
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) {
        alert.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>