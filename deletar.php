<?php
    include('conexao.php');

    $id = $_GET['id'];
    
    $comando = "DELETE FROM pokemon WHERE id = $id";

    $resultado = $conn->query($comando);
?>
<script>
    window.location.replace("pokedex.php")
</script>