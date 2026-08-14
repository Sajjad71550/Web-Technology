<?php
session_start();

$name = "";
$password = "";
$message = "";
$remember = false;

// Check remember cookie
if (isset($_COOKIE["remember_user"])) {
    $name = $_COOKIE["remember_user"];
    $remember = true;
}

$valid = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Remember Me
    $remember = isset($_POST["remember"]) && $_POST["remember"] === "1";

    // Username validation
    if (empty($name) || strlen($name) < 5) {
        $message = "User Name Must be at least 5 Char";
        $valid = false;
    }

    // Password validation
    if (empty($password) || strlen($password) < 5) {
        $message = "Password Must be at least 5 Char";
        $valid = false;
    }

    // If validation is successful
    if ($valid) {

        // Create session
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $name;

        // Success message
        $message = "Welcome " . $name . " Log in successful! Session created.";

        // Create Remember Me cookie
        if ($remember) {

            setcookie(
                "remember_user",
                $name,
                time() + (86400 * 30),
                "/"
            );

        } else {

            // Delete cookie
            setcookie(
                "remember_user",
                "",
                time() - 3600,
                "/"
            );
        }

        // Save user information into JSON file
        $jsonfile = "../Model/user.json";
        $users = [];

        if (file_exists($jsonfile)) {

            $jsonData = file_get_contents($jsonfile);

            $users = json_decode($jsonData, true) ?? [];
        }

        // Add new user
        $users[] = [
            "username" => $name,
            "password" => password_hash($password, PASSWORD_DEFAULT),
            "timestamp" => time()
        ];

        // Save data
        file_put_contents(
            $jsonfile,
            json_encode($users, JSON_PRETTY_PRINT)
        );
    }
}

?>