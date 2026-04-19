<?php
include "../config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_POST) {

    if (isset($_POST['ok'])) {
        $estado = 'aprovado';
    } else {
        $estado = 'rejeitado';
    }

    $stmt = $conn->prepare("
        UPDATE pedidos 
        SET estado=?, observacoes=?, aprovado_por=?, data_decisao=NOW() 
        WHERE id=?
    ");

    $stmt->execute([
        $estado,
        $_POST['obs'],
        $_SESSION['user']['id'],
        $_POST['id']
    ]);
}

$pedidos = $conn->query("
SELECT pedidos.*, cursos.nome AS curso_nome
FROM pedidos
LEFT JOIN cursos ON pedidos.curso_id = cursos.id
WHERE pedidos.estado='pendente'
");

foreach ($pedidos as $p) {

    echo "Pedido " . $p['id'] . "<br>";
    echo "Curso: " . $p['curso_nome'] . "<br>";

    echo "<form method='POST'>
        <input name='id' value='{$p['id']}' hidden>
        Obs: <input name='obs'><br>
        <button name='ok'>Aprovar</button>
        <button name='no'>Rejeitar</button>
    </form><hr>";
}


echo '
<form action="/sistema_academico/dashboard.php">
    <button type="submit">Voltar ao Dashboard</button>
</form>
';
?>