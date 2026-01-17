<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="main">
    <div class="grid">
        <div class="contact-info">
            <h2>Date de contact</h2>
            <p><strong>Telefon:</strong> +40 712 345 678</p>
            <p><strong>Email:</strong> contact@clinica.ro</p>
            <p><strong>Adresa:</strong> Str. Sanatatii nr. 12, Craiova</p>
            <p><strong>Program:</strong><br>Luni - Vineri: 08:00 - 18:00<br>Sambata: 09:00 - 13:00</p>
        </div>

        <div class="contact-form">
            <h2>Trimite-ne un mesaj</h2>
            <form action="send_message.php" method="POST">
                <label for="nume">Nume</label>
                <input type="text" id="nume" name="nume" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="mesaj">Mesaj</label>
                <textarea id="mesaj" name="mesaj" rows="5" required></textarea>

                <button type="submit" class="btn">Trimite</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>