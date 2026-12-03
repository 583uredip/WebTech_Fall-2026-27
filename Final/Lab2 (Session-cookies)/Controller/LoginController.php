<?php

function validateUserName($Username)
{
    if ($Username === "") return "Username Is Required";
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $Username))
        return "Username must be 4–20 characters (letters, numbers, or underscores).";
    return "";
}

function validatePassword($Password)
{
    if ($Password === "") return "Password Is Required";
    return "";
}

$Username = $Password = "";
$UsernameError = $PasswordError = "";

$Message="";
$Remember=false;
if (isset($_COOKIE["remember_user"]))
    {
        $Username=$_COOKIE["remember_user"];
        $Remember=true;
    }

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $UsernameError = validateUserName($Username);
    $PasswordError = validatePassword($Password);

    if ($UsernameError === "" && $PasswordError === "")
    {
        /*header("Location: Dashbord.php");
        exit();*/

        $_SESSION["loged_in"] =true;
        $_SESSION["username"]=$Username;
        $Message="Loged Success";

        if($Remember)
            {
                setcookie("remember_user",$Username,time() + 86400, "/");
            }

            else
                {
                    setcookie("remember_user","",time()-86400,"/");
                }
    }
}
?>