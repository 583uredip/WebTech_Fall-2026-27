<?php
require_once __DIR__ . "/../Model/db.php";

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

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $UsernameError = validateUserName($Username);
    $PasswordError = validatePassword($Password);

    if ($UsernameError === "" && $PasswordError === "")
    {
        header("Location: Dashbord.php");
        exit();
    }
}
?>