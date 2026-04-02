<?php
include('connection.php');

$con = connection();

$sql = "SELECT * FROM users";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <link rel="stylesheet" href="CSS/style.css">

    <title>Usuarios CRUD</title>
</head>

<body>    
<div class="usser-form">
    <form action="insert_users.php" method="POST">
        <h1>Crear usuario</h1>

        <input type="text" name="name" placeholder="Nombre">
        <input type="text" name="lastname" placeholder="Apellido">
        <input type="text" name="username" placeholder="Username">
        <input type="text" name="password" placeholder="Password">
        <input type="text" name="email" placeholder="Email">
       
        <input type="submit" value="Agregar usuario">
    </form>
</div>

<div class="ussers-table">
    <h2>Usuarios registrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Username</th>
                <th>Password</th>
                <th>Email</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        
        <tbody>
            <?php while ($row = mysqli_fetch_array($query)): ?>
            <tr>
                
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['lastname'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['password'] ?></td>
                <td><?= $row['email'] ?></td>

                <td><a href="update.php?id=<?= $row['id'] ?>" class="usser-table--edit">Editar</a></td>
                <td><a href="delete_user.php?id=<?= $row['id'] ?>"class="usser-table--delete">Eliminar</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>                
    </table>
</div>

</body>
</html>