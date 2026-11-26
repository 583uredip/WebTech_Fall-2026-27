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
    <form method="post" action="" target="_blank">
        <label for="name">Name</label>
        <input type="text" id="Name" name="name">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone">
        <label for="Email">Email</label>
        <input type="email" id="Email" name="Email">
        <label for="Username">Username</label>
        <input type="text" id="username" name="Username">
        <label for="Password">Password</label>
        <input type="password" id="Password" name="Password">
        <input type="submit" id="submit" value="Register">

    </form>
</body>
</html>
<?php
echo "My name is redip";
echo "<br>";
$color="red";
$color2="green";
ECHO $color;
echo "<br>";
echo "$color ".""."$color2 ";
echo "<br>";
print $color;
echo "<br>";
echo "Ei da Holo $color color";
echo"<br>";
echo 'Ei da holo $clor2';
echo "<br>";
echo "Ei da Holo $color2 color";
$num1=20;
$num2=30;
$text="Php is verry good language";
echo"<br>";
echo $num1 + $num2 ."<br>";
var_dump($num1);
var_dump($num2);
echo "<br>";
var_dump($text);
echo "<br>";
$cars=array("Xoimi","Oppo","Vivo","Relme");
echo "$cars[0]<br>";
for($i=0;$i<4;$i++)
    {
        echo"$cars[$i] <br>";
    }

    var_dump($cars);
    echo "<br>";
    $name =array("Name"=>"Rahul","Address"=>"Kushtia","Id"=>"24---33-434");
    var_dump($name);
    echo"<br>";
    foreach ($name as $x=>$y)
        {
            echo "$x:$y <br>";
        }
    
    if($num1 <100)
        {
            echo "Lower Number";
        }
        else
            {
                echo " Higest Number";
            }
?>
