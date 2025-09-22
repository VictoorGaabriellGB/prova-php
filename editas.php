<?php
    include('conexao.php');

    $id = $_GET['id'];

    $select = "select * from pokemon where id = $id";
    $result = $conn->query($select);

    $object = $result->fetch_object();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/favicon-16x16.png" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Pokémon</title>
</head>
<body>
    <header>
        <div class="Manoel">
            <img src="assets/International_Pokémon_logo.svg.png" alt="" id="logo">
        
            <a href="pokedex.php" id="link-poke"><button id="poke-btn"><img src="assets/pokedex.png" alt="" id="pokedex"><strong>Pokédex</strong></button></a>
        </div>
    </header>
    <main>
        <img src="assets/ash.png" alt="">
        <div class="container-form">
            <h1>Edite o seu Pokémon!</h1>
            <form action="editar.php">
            <input type="text" name="id" hidden value="<?=$id?>">
            <input type="text" name="nome" placeholder="Informe o nome do Pokémon" value="<?=$object->nome?>">
            <input type="text" name="tipo" placeholder="Qual o tipo?" value="<?=$object->tipo?>">
            <button type="submit">Editar</button>
        </form>
        </div>
    </main>
</body>
</html>