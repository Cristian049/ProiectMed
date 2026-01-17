<?php include 'db.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medici</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="main">
    <h1>Echipa medicala</h1>
    <div class="grid">
      <?php
    $result = $conn->query("SELECT * FROM medici");
    
    while($row = $result->fetch_assoc()){
      echo "<div class=\"medic\">
      <span>" . $row['nume'] . "</span>
      <p>Specializare: " . $row['specializare'] . "</p>
      <p>Email: " . $row['email'] . "</p>
      </div>";
    }
    ?>
    </div>
    <a href="adauga_medic.php" class="btn">Adauga medic</a>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
