<?php
    session_start();

    $message = "";

    if($_SERVER['REQUEST_METHOD'] == "POST") {
        // fetch useename and password from the form
        $username = $_POST["txtUserName"];
        $password = $_POST["txtPassword"];

        echo "username: " . $username . "<BR>";
        echo "password: " . $password . "<BR>";

        // connect to the database
        require_once "db_connect.php";

        //$sql = "SELECT user_id FROM table WHERE user_name = :user_name AND password = :password;";
        $sql = "CALL sp_log_login(:user_name, :password)";
        
        $stmt = $pdo->prepare($sql);

        // connect to the database and execute the stored procedure
        $stmt->execute(["user_name" => $username, "password" => $password]);

        $user = $stmt->fetch();

        if($user) {
            session_regenerate_id();

            // store user information in the session
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["user_name"];
            
            // load diary page
            header("Location: diary.php");
            exit;
        }
        else {
            // failure message
            $message = "Invalid username or password. Please try again.";
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <!--Meta data-->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--Meta title-->
        <title>Login Page</title>
        <!--Stylesheet-->
        <link rel="stylesheet" href="main.css">
        <!--Javascript file-->
        <script src="Validator.js" defer></script>
    </head>
    <body>
        <!--Main title-->
        <header>
            <h1>Login</h1>
            <?php include 'menu.php'; ?>
        </header>

        <main>
            <form name="loginForm" id="loginForm" onsubmit="return validateLoginForm();" action="login.php" method="post">
                <!--Name field-->
                <div class="row">
                    <label for="txtUserName" id="lblUserName" name="lblUserName">User Name:</label>
                    <input type="text" name="txtUserName" id="txtUserName" required>
                    <div class="error" id="txtUserNameErr"></div>
                </div>

                <!--Password field-->
                <div class="row">
                    <label for="txtPassword" id="lblPassword" name="lblUserName">Password:</label>
                    <input type="password" name="txtPassword" id="txtPassword">
                    <div class="error" id="txtPasswordErr"></div>
                </div>

                <!--Submit button-->
                <div class="row">
                    <input type="submit" value="Submit">
                </div>
            </form>
        </main>
    </body>
</html>