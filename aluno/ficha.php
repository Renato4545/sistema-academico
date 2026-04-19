<?php 
include "../config.php";

$cursos = $conn->query("SELECT * FROM cursos");
?>

<form action="submeter_ficha.php" method="POST" enctype="multipart/form-data">

    <label>Curso:</label>
    <select name="curso" required>
        <?php foreach($cursos as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nome'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    Foto: <input type="file" name="foto" required><br><br>

    <button type="submit">Submeter</button>

</form>

<br><br>
<button onclick="history.back()">Voltar</button>