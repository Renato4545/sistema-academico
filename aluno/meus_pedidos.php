<?php
require_once "../config.php";
require_once "../auth.php";

if ($_SESSION['role'] != 'aluno') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM pedidos WHERE user_id = ?");
$stmt->execute([$user_id]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Os Meus Pedidos de Matrícula</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Curso</th>
        <th>Estado</th>
        <th>Observações</th>
    </tr>

    <?php foreach ($pedidos as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['curso_id'] ?></td>
        <td><?= $p['estado'] ?></td>
        <td><?= $p['observacoes'] ?? '-' ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="../dashboard.php">Voltar</a>