<?php
include "../Controller/Formvalidation.php";
?>
<!DOCTYPE html>
<html>
    <head>
        <title> Login Page </title>
        <script>
            function collect_data()
            {
                let name = document.getElementById("name").value.trim();
                let email = document.getElementById("email").value.trim();
                let website = document.getElementById("website").value.trim();
                let comment = document.getElementById("comment").value.trim();
                let gender = document.querySelector('input[name="gender"]:checked');
                let valid = true;
                let message="";

                if(name.length <1)
                {
                    message+="Name cannot be empty\n";
                    valid = false;
                }
                if(email.length <1)
                {
                    message+="Email cannot be empty\n";
                    valid = false;
                }
                if(website.length <1)
                {
                    message+="Website cannot be empty\n";
                    valid = false;
                }
                if(comment.length <10)
                {
                    message+="Comment should be 10 character\n";
                    valid = false;
                }
                if(gender == null)
                {
                    message+="Gender should be selected\n";
                    valid = false;
                }
                if(!valid)
                {
                    alert(message);
                }
                return valid;

            }
        </script>
    </head>
    <body>
        <h1> PHP Form Validation </h1>
        <p style="color:red"> * required field </p>

       <form method="post" action="" onsubmit="return collect_data()"> 
        <table>
            <tr>
                <td> <label for="name"> Name: </label></td>
                <td> <input type="text" id="name" name="name" value="<?php echo $name; ?>">
                </td>
                <td> <span style="color:red">*</span> </td>
            </tr>

            <tr>
                <td> <label for="email"> Email: </label></td>
                <td> <input type="text" id="email" name="email" value="<?php echo $email; ?>">
                </td>
                <td> <span style="color:red">*</span> </td>
            </tr>

            <tr>
                <td> <label for="website"> Website: </label></td>
                <td> <input type="text" id="website" name="website" value="<?php echo $website; ?>">
                </td>
            </tr>

            <tr>
                <td> <label for="comment"> Comment: </label></td>
                <td> <textarea id="comment" name="comment"><?php echo $comment; ?></textarea>
                </td>
            </tr>

            <tr>
                <td> Gender: </td>
                <td>
                    <input type="radio" id="male" name="gender" value="Male">
                    <label for="male"> Male </label>

                    <input type="radio" id="female" name="gender" value="Female">
                    <label for="female"> Female </label>

                    <input type="radio" id="other" name="gender" value="Other">
                    <label for="other"> Other </label>

                    <?php echo $gender ?>
                </td>
                <td> <span style="color:red">*</span> </td>
            </tr>

            <tr>
                <td>
                    <input type="checkbox" id="rememberuser" name="rememberuser" value="1">
                    <label for="rememberuser"> Remember Me </label>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" id="submit" value="Submit">
                    <input type="reset" id="reset">
                </td>
            </tr>
        </table>
       </form>
    </body>
</html>