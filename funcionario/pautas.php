<?php 
include "../config.php";

if($_POST){
    $conn->prepare("INSERT INTO pautas(uc_id, ano, epoca) VALUES(?,?,?)")
    ->execute([
        $_POST['uc'],
        $_POST['ano'],
        $_POST['epoca']
    ]);

    echo "<p style='color:green;'>✔ Pauta criada com sucesso!</p>";
}

$ucs = $conn->query("SELECT * FROM ucs");
?>

<h2>Criar Pauta</h2>

<form method="POST">

    UC:
    <select name="uc" required>
        <?php foreach($ucs as $u): ?>
            <option value="<?= $u['id'] ?>">
                <?= $u['nome'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    Ano:
    <select name="ano" required>
        <option value="1">1º Ano</option>
        <option value="2">2º Ano</option>
    </select>
    <br><br>

    Época:
    <select name="epoca" required>
        <option value="Normal">Avaliação Contínua</option>
        <option value="Recurso">Época de Exames</option>
        <option value="Especial">Época Especial de Exames</option>
    </select>
    <br><br>

    <button type="submit">Criar Pauta</button>
</form>

<br>

<form action="/sistema_academico/dashboard.php">
    <button type="submit">Voltar ao Dashboard</button>
</form>