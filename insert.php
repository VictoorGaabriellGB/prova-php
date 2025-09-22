<?php
    include('conexao.php');
    $nome = $_GET['nome'];
    $tipo = $_GET['tipo'];

    $comando = "INSERT into pokemon (nome, tipo) values ('$nome','$tipo')";

    $resultado = $conn->query($comando);
    
    if ($resultado == true) {
        echo 'Pokemon adicionado!';

    }
    else{
        echo 'Pokemon n adicionado';
    }
?>
<script>
    window.location.replace("index.html")
</script>