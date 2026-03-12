<?php  require_once "app.php"; ?>
<style>
.form-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 69px 69px 57px 43px;
    margin: 1% 12% 10% 14%;
}

.form-group {
    margin-bottom: 20px;
}

.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.form-btn {
    text-align: center;
}

.form-btn input[type="submit"] {
    padding: 10px 20px;
    background-color: #0077b6;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.form-btn input[type="submit"]:hover {
    background-color: #005d82;
}

a {
    text-decoration: none;
    color: #0077b6;
}

a:hover {
    text-decoration: underline;
}
</style>
<main>
    <section id="hero">
        <h1> EXPLORE THE TIME TRACKER </h1>
        <div class="form-container">
            <?php
                // Check if the login form was submitted
                if (isset($_POST["login"])) {
                    // Retrieve username and password from the form
                    $username = $_POST['email'];
                    $password = $_POST['password'];

                    // Sanitize inputs to prevent SQL injection
                    $username = mysqli_real_escape_string($conn, $username);

                    // Prepare password for comparison
                    $password = password_hash($password, PASSWORD_DEFAULT);

                    // SQL query to fetch user with the provided credentials
                    $sql = "SELECT * FROM `users` WHERE  email='$username'";
                    $result = mysqli_query($conn, $sql);

                    // Check if a user was found
                    if ($result && mysqli_num_rows($result) == 1) {
                        $row = mysqli_fetch_assoc($result);

                        // Verify password
                        if (password_verify($_POST['password'], $row['password'])) {
                            // Password is correct, start a new session
                            $_SESSION['name'] = $row['name'];
                            $_SESSION['email'] = $row['email'];
                            $_SESSION['type'] = $row['type'];
                            $_SESSION['id'] = $row['id'];

                            // Get user ID and current time
                            $userid =  $row['id'];
                            $login_time = date('Y-m-d H:i:s');
                            $name = $row['name'];
                            $log = "INSERT INTO `login_record` ( `user_id`,`login_time`, `name`) VALUES ('$userid','$login_time','$name')";
                            $result1 = mysqli_query($conn, $log);

                            header("Location: admin/dashboard.php");
                            exit;
                        } else {
                            // Password is incorrect
                            echo "<h1> Login failed. Invalid username or password.</h1>";
                        }
                    } else {
                        // No user found with the provided username
                        echo "<h1> Login failed. Invalid username or password.</h1>";
                    }
                }
                ?>

            <form action="login.php" method="post">
                </p>
                <div class="form-group">
                    <input type="email" placeholder="Please enter your email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <input type="password" placeholder="Please enter your password" name="password"
                        class="form-control">
                </div>
                <div class="form-btn">
                    <input type="submit" value="login" name="login" class="btn-primary">
                </div>
                <p>Don’t have an account? <a href="register.php">Sign up!</a>
            </form>
    </section>
    </section>
</main>
</section>
<?php require_once "footer_page.php";  ?>