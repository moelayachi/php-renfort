<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="3.php" method="POST">
    <label>Name</label><br>
    <input type="text" name="Name">
    <input type="submit" value="Send">
    </form>
    </body>
    </html>
    <?php
        echo "Hello: {$_POST["Name"]}";