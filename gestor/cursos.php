<?php
include "../config.php";

if($_POST){
    $stmt=$conn->prepare("INSERT INTO cursos(nome) VALUES(?)");
    $stmt->execute([$_POST['nome']]);
}

$cursos=$conn->query("SELECT * FROM cursos");

foreach($cursos as $c){
    echo $c['nome']."<br>";
}
?>

<form method="POST">
Nome curso: <input name="nome">
<button>Guardar</button>
</form>

<br><br><button onclick='history.back()'>Voltar</button>