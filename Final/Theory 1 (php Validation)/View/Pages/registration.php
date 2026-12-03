<?php
include "../../Controller/registrationController.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page </title>
    <link rel="stylesheet" href="../Degien/Degien.css">
</head>
<body>
    <h1>Registration Page</h1>
    <form method="post" action="">
        <label for="name">Name</label>
        <input type="text" id="Name" name="name" value="<?php echo htmlspecialchars($Name);?>">
        <span class="error"> <?php echo $NameError;?> </span>
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone); ?>">
        <span class="error"><?php echo $PhoneError;?></span>
        <label for="Email">Email</label>
        <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email) ;?>">
        <span class="error"><?php echo $EmailError;?></span>
        <label for="Username">Username</label>
        <input type="text" id="username" name="Username" value="<?php echo htmlspecialchars($Username);?>">
        <span class="error"><?php echo $UsernameError; ?></span>
        <label for="Password">Password</label>
        <input type="password" id="Password" name="Password">
        <span class="error"><?php echo $PasswordError;?></span>
        <input type="submit" id="submit" value="Register" >
    </form>
<p>Already have an account? <a href="Login.php">Login</a></p></body>
</html>
