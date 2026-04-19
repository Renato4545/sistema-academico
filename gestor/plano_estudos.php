<?php
include "../config.php";

$cursos=$conn->query("SELECT * FROM cursos");
$ucs=$conn->query("SELECT * FROM ucs");

if($_POST){
    $stmt=$conn->prepare("INSERT INTO plano_estudos(curso_id,uc_id,ano,semestre) VALUES(?,?,?,?)");
    $stmt->execute([$_POST['curso'],$_POST['uc'],$_POST['ano'],$_POST['sem']]);
}

?>

<form method="POST">
Curso:
<select name="curso">
<?php foreach($cursos as $c) echo "<option value='{$c['id']}'>{$c['nome']}</option>"; ?>
</select>

UC:
<select name="uc">
<?php foreach($ucs as $u) echo "<option value='{$u['id']}'>{$u['nome']}</option>"; ?>
</select>

Ano: <input name="ano">
Semestre: <input name="sem">

<button>Adicionar</button>
</form>

<br><br><button onclick='history.back()'>Voltar</button>