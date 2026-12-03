<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Degien/Degien.css">
    <title>Login Page</title>
</head>
<body>
    <h1>Login Page</h1>
    <form method="post" action="">
        <label for="Username">Username</label>
        <input type="text" id="Username" name="Username" value="<?php echo htmlspecialchars($Username); ?>">
        <span class="error"><?php echo $UsernameError; ?></span>

        <label for="Password">Password</label>
        <input type="password" id="Password" name="Password">
        <span class="error"><?php echo $PasswordError; ?></span>
        <p>
    <input type="checkbox" name="remember" id="remember"
    <?php if ($Remember) echo "checked"; ?>>
    Remember Me
</p>
        <input type="submit" id="submit" value="Login">
    </form>
</body>
</html>