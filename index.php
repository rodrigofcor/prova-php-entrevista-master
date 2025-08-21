<?php

require 'connection.php';

$connection = new Connection();

$users = $connection->query("SELECT * FROM users")->fetchAll(PDO::FETCH_OBJ);
$colors = $connection->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_OBJ);
$userColors = $connection->query("SELECT * FROM user_colors")->fetchAll(PDO::FETCH_OBJ);

$userColorsArr = [];
foreach($userColors as $userColor) {
    if(!isset($userColorsArr[$userColor->user_id])){
        $userColorsArr[$userColor->user_id] = [];
    }

    array_push($userColorsArr[$userColor->user_id], $userColor->color_id);
}

echo " 
    <a href='create_user.php'>Novo usuário</a>

    <table border='1'>
        <tr>
            <th>ID</th>    
            <th>Nome</th>    
            <th>Email</th>
            <th>Ação</th>
";

foreach($colors as $color) {
    echo "<th>{$color->name}</th>";
}

echo "</tr>";


foreach($users as $user) {
    echo "<tr>
            <td>{$user->id}</td>
            <td>{$user->name}</td>
            <td>{$user->email}</td>
        ";

    foreach($colors as $color) {
        if(in_array($color->id, $userColorsArr[$user->id] ?? [])) {
            echo "<td>X</td>";
        } else {
            echo "<td></td>";
        }
    }

    echo "<td>
            <a href='edit_user.php?id={$user->id}'>Editar</a>
            <a href='delete_user.php?id={$user->id}'
                onclick=\"return confirm('Tem certeza que deseja excluir o usuário \'{$user->name}\'?')\">
                Excluir
            </a>
            </td>
        </tr>";
}

echo "</table>";
