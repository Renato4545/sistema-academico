<?php
require_once "../config.php";
require_once "../auth.php";

if ($_SESSION['user']['role'] != 'aluno') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$stmt = $conn->prepare("SELECT * FROM fichas WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id]);
$ficha = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Estado da Ficha</h2>

<?php if (!$ficha): ?>
    <p>Não tens ficha criada ainda.</p>
<?php else: ?>
    <p><b>Estado:</b> <?= $ficha['estado'] ?></p>
    <p><b>Observações:</b> <?= $ficha['observacoes'] ?? 'Sem observações' ?></p>
<?php endif; ?>

<a href="../dashboard.php">Voltar</a>