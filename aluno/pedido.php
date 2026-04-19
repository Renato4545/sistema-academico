<?php
include "../config.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

if ($_POST) {

    $stmt = $conn->prepare("
        INSERT INTO pedidos (user_id, curso_id, estado)
        VALUES (?, ?, 'pendente')
    ");

    $stmt->execute([
        $user_id,
        $_POST['curso_id']
    ]);

    echo "<p style='color:green'>Pedido enviado!</p>";
}

$cursos = $conn->query("SELECT * FROM cursos");
?>

<form method="POST">
    <label>Curso:</label>
    <select name="curso_id" required>
        <?php foreach($cursos as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nome'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Fazer Pedido</button>
</form>

<!-- <button onclick="history.back()">Voltar</button> -->


<form action="/sistema_academico/dashboard.php">
    <button type="submit">Voltar ao Dashboard</button>
</form>