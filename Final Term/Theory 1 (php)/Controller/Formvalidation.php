<?php
session_start();

$name="";
$email="";
$website="";
$comment="";
$gender="";

if(isset($_COOKIE["remember_user"]))
    {
        $name = $_COOKIE["remember_user"];
    }

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $name=trim($_POST["name"] ?? "");
        $email=trim($_POST["email"] ?? "");
        $website=trim($_POST["website"] ?? "");
        $comment=trim($_POST["comment"] ?? "");
        $gender=trim($_POST["gender"] ?? "");
        $remember = isset($_POST["rememberuser"]) && $_POST["rememberuser"] === "1";

        if(!empty($name))
            {
                echo "Username: ".$name;
                echo "<br>";
            }
            else{
                echo "Name is Required";
            }

        if(!empty($email))
            {
                echo "Email: ".$email;
                echo "<br>";
            }
            else{
                echo "Email is Required";
            }

        if(!empty($website))
            {
                echo "Website: ".$website;
                echo "<br>";
            }
            else{
                echo "Website is Required";
            }

        if(!empty($comment) && strlen($comment)>=10)
            {
                echo "Comment: ".$comment;
                echo "<br>";
            }
            else{
               echo "Comment Must be at least 10 Charectar";
            }

        if(!empty($gender))
            {
                echo "Gender: ".$gender;
                echo "<br>";
            }
            else{
                echo "Gender is Required";
            }

        if($remember)
            {
                setcookie("remember_user", $name, time()+86400*30, "/");
            }
            else{
                setcookie("remember_user", "", time()-3600, "/");
            }
    }
?>