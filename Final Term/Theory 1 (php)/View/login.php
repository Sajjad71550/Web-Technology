<?php
include "../Controller/Loginvalidation.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>

    <script>
        function collect_data()
        {
            let name = document.getElementById("name").value.trim();
            let password = document.getElementById("password").value.trim();

            let valid = true;
            let message = "";

            if (name.length < 5)
            {
                message += "User Name Should be at least 5 Characters\n";
                valid = false;
            }

            if (password.length < 5)
            {
                message += "Password Must be at least 5 Characters";
                valid = false;
            }

            if (!valid)
            {
                alert(message);
            }

            return valid;
        }
    </script>
</head>
<?php if (!empty($message)) { ?>
    <h3><?php echo htmlspecialchars($message); ?></h3>
<?php } ?>
<body>

<form method="post" action="" onsubmit="return collect_data()">

    <table>

        <tr>
            <td>
                <label for="name">User Name:</label>
            </td>

            <td>
                <input type="text" id="name" name="name">
                <?php echo htmlspecialchars($name); ?>
            </td>
        </tr>

        <tr>
            <td>
                <label for="password">Password:</label>
            </td>

            <td>
                <input type="password" id="password" name="password">
                <?php echo htmlspecialchars($password); ?>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <input type="checkbox"
                       id="remember"
                       name="remember"
                       value="1"
                       <?php echo $remember ? "checked" : ""; ?>>

                <label for="remember">Remember Me</label>
            </td>
        </tr>

        <tr>
            <td>
                <input type="submit" value="LogIn">
                <input type="reset" value="Reset">
            </td>
        </tr>

    </table>

</form>

</body>
</html>