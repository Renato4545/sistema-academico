<?php
include "../config.php";

if($_POST){
    $conn->prepare("INSERT INTO ucs(nome) VALUES(?)")->execute([$_POST['nome']]);
}

$ucs=$conn->query("SELECT * FROM ucs");

foreach($ucs as $u){
    echo $u['nome']."<br>";
}
?>

<form method="POST">
UC: <input name="nome">
<button>Guardar</button>
</form>

<br><br><button onclick='history.back()'>Voltar</button>