<?php
require_once __DIR__ . "/../Model/db.php";
function validateName($Name)
{
    if ($Name === "") return "Name Is Required";
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        return "Enter a valid name (3–50 letters, spaces, or dots).";
    return "";
}

function validatePhone($Phone)
{
    if ($Phone === "") return "Phone Is Required";
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
        return "Enter a valid Bangladeshi phone number.";
    return "";
}

function validateEmail($Email)
{
    if ($Email === "") return "Email Is Required";
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
        return "Enter A Valid Email Address";
    return "";
}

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
    if (strlen($Password) < 8) return "Password Must Be At Least 8 Characters";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        return "Password must include uppercase, lowercase, number, and special characters.";
    return "";
}

$Name = $Phone = $Email = $Username = $Password = "";
$NameError = $PhoneError = $EmailError = $UsernameError = $PasswordError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $Name     = trim($_POST["Name"] ?? "");
    $Phone    = trim($_POST["Phone"] ?? "");
    $Email    = trim($_POST["Email"] ?? "");
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $NameError     = validateName($Name);
    $PhoneError    = validatePhone($Phone);
    $EmailError    = validateEmail($Email);
    $UsernameError = validateUserName($Username);
    $PasswordError = validatePassword($Password);

    if ($NameError === "" && $PhoneError === "" && $EmailError === ""
        && $UsernameError === "" && $PasswordError === "")
    {
        $bd=new Database();
        if($bd->userExit($Username,$Email))
            {
                $UsernameError="User Alredy Exist";
            }
            else if($bd->creatuser($Name,$Phone,$Email,$Username,$Password))
                {
                        header("Location: Dashbord.php");
                        exit();
                }

                else
                    {
                        $UsernameError="Registration Faild,Try Again";
                    }

    }

    }

?>