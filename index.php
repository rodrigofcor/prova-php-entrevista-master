<?php

require 'connection.php';

$connection = new Connection();

$users = $connection->query("SELECT * FROM users");

echo " 
    <a href='create_user.php'>Novo usuário</a>

    <table border='1'>
        <tr>
            <th>ID</th>    
            <th>Nome</th>    
            <th>Email</th>
            <th>Ação</th>    
        </tr>
";

foreach($users as $user) {
    echo "<tr>
            <td>{$user->id}</td>
            <td>{$user->name}</td>
            <td>{$user->email}</td>
            <td>
                <a href='edit_user.php?id={$user->id}'>Editar</a>
                <a href='delete_user.php?id={$user->id}'
                    onclick=\"return confirm('Tem certeza que deseja excluir o usuário \'{$user->name}\'?')\">
                    Excluir
                </a>
              </td>
            </tr>";
}

echo "</table>";
