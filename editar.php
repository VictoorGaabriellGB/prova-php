<?php
    include('conexao.php');

    $id = $_GET['id'];
    $nome = $_GET['nome'];
    $tipo = $_GET['tipo'];

    $comando = "UPDATE pokemon set nome = '$nome', tipo = '$tipo' WHERE id = $id";

    $result = $conn->query($comando);
?>
<script>
    window.location.replace("pokedex.php")
</script>