<?php
include "../config.php";

if($_POST){
    $conn->prepare("INSERT INTO notas(pauta_id,aluno_id,nota) VALUES(?,?,?)")
    ->execute([$_POST['pauta'],$_POST['aluno'],$_POST['nota']]);
}
?>

<form method="POST">
Pauta ID:<input name="pauta">
Aluno ID:<input name="aluno">
Nota:<input name="nota">

<button>Guardar</button>
</form>

<br><br><button onclick='history.back()'>Voltar</button>