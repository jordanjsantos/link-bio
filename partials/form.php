<h3>Adicionar Link</h3>

<?php
$title = $_POST['title'] ?? '';
$url = $_POST['url'] ?? '';
?>

<form method="post">
    <div>
        <label for="title">Título do Formulário</label>
        <input type="text" name="title">
    </div>
    <br>
    <div>
        <label for="url">URL do Formulário</label>
        <input type="text" name="url">
    </div>
    <br>

    <button type="submit">Cadastrar</button>
</form>

<?php
if ($title !== '' && $url !== '') {
    echo $title . ' ' . $url;
}
?>