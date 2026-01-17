<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicii Medicale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="main">
    <div class="contact-form">
        <h1>Adauga medic</h1>
        <form action="" method="POST">
            <label for="nume">Nume</label>
            <input type="text" id="nume" name="nume" required>

            <label for="specializare">Specializare</label>
            <input type="text" id="specializare" name="specializare" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <button type="submit" name="submit" class="btn">Adauga medic</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>


<?php
if(isset($_POST['submit'])){
    $nume = $_POST['nume'];
    $specializare = $_POST['specializare'];
    $email = $_POST['email'];

    $sql = "INSERT INTO medici (nume, specializare, email) VALUES ('$nume','$specializare','$email')";
    if($conn->query($sql) === TRUE){
        echo "<p>Medicul a fost adaugat!</p>";
    } else {
        echo "Eroare: " . $conn->error;
    }
}
?>
</body>
</html>