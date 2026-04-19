<?php
include "../config.php";

$fichas=$conn->query("
    SELECT * FROM fichas 
    WHERE estado='submetida' 
    ORDER BY id DESC
");

if ($fichas->rowCount() == 0) {
    echo "Nenhuma ficha submetida.";
}

foreach($fichas as $f){
    echo "Ficha ID: ".$f['id']."<br>";
    //echo "User: ".$f['user_id']."<br>";
    echo "Curso: ".$f['curso_id']."<br><br>";

    echo "<img src='../uploads/".$f['foto']."' width='150'><br><br>";

    echo "<form method='POST'>
    <input name='id' value='{$f['id']}' hidden>
    Observações:<input name='obs'><br>
    <button name='ap' value='1'>Aprovar</button>
    <button name='rej' value='1'>Rejeitar</button>
    </form><hr>";
}

if($_POST){

    $estado = isset($_POST['ap']) ? 'aprovada' : 'rejeitada';

    $stmt=$conn->prepare("
        UPDATE fichas 
        SET estado=?, observacoes=?, aprovado_por=?, data_decisao=NOW() 
        WHERE id=?
    ");

    $stmt->execute([
        $estado,
        $_POST['obs'],
        $_SESSION['user']['id'],
        $_POST['id']
    ]);

    header("Location: validar_fichas.php");
    exit;
}

//echo "<br><br><button onclick='history.back()'>Voltar</button>";

echo '
<form action="/sistema_academico/dashboard.php">
    <button type="submit">Voltar ao Dashboard</button>
</form>
';
?>