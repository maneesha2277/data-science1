<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index1.php" method="get">
        <label for="">Username</label>
        <input type="text" name="username"><br> <br>
        <label for="">Password</label>
        <input type="text" name="password"><br><br>
        <input type="submit" name="submit">

    </form>

    <?php
    $username=$_POST['username'];
    $password=$_POST['password'];

    ?>
    
    
</body>
</html>