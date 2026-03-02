<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Users CRUD</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h2>Dodaj korisnika</h2>

<form action="create.php" method="POST">
    <input type="text" name="ime" placeholder="Ime" required>
    <input type="text" name="prezime" placeholder="Prezime" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Dodaj</button>
</form>

<h2>Lista korisnika</h2>

<table>
<tr>
    <th>ID</th>
    <th>Ime</th>
    <th>Prezime</th>
    <th>Email</th>
    <th>Akcije</th>
</tr>

<?php
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['ime']."</td>
        <td>".$row['prezime']."</td>
        <td>".$row['email']."</td>
        <td>
            <a href='update.php?id=".$row['id']."'>Edit</a>
            <a href='delete.php?id=".$row['id']."'>Delete</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>