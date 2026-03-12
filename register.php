<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="form-container">
        <! Doctype html>
            <html lang="en">

            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                <title> Registration Form</title>

                <style>

.form-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 69px 69px 57px 43px;
    margin: 1% 12% 10% 14%;
}

.form-group1 {
    margin-bottom: 20px;
}


.form-group1 input[type="email"],
.form-group1 input[type="password"] {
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

                h1 {
                    font-family: sans-serif;
                    display: block;
                    font-size: 2rem;
                    font-weight: bold;
                    text-align: center;
                    letter-spacing: 3px;
                    color: #0077b6;
                    text-transform: uppercase;
                }

                p {
                    font-family: sans-serif;
                    display: block;
                    /* font-size: 2rem;   */

                    text-align: center;
                    /* letter-spacing: 3px;   */
                    color: #0077b6;
                }

                #admin a {
                    text-decoration: none;
                }

                .form-group {
                    width: 90%;
                    /* text-align: center;   */
                }

                .btn-primary {
                    color: #0077b6;
                }


                form {
                    border: 5px solid #ccc;
                    /* font-size: 1.5rem; */
                    font-weight: 100;
                    /* font-family: 'Lato'; */
                    padding: -4px;
                }
                </style>

            </head>

            <body>
                <?php
                require_once "database.php";
                $nameErr = "";
                $emailErr = "";
                $passErr = "";

                $name = "";
                $email = "";
                $pass = "";
                if (isset($_POST["submit"])) {
                    $name = $_POST["name"];
                    $email = $_POST["email"];
                    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);

                    $sql = "select * from users where email = '$email'";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $count = mysqli_num_rows($result);
                    //  echo $count; exit;
                    if ($count == 1) {
                        echo "<h1> this Email id already insert </h1>";
                    } else {
                        $sql = "INSERT INTO `users`(`name`, `password`, `email`, `type`, `created_at`) VALUES ('$name','$pass', '$email', 2, now())";

                        if ($conn->multi_query($sql) === true) {
                            echo "New records created successfully";
                            header("Location: login.php");

                            exit();
                        } else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                        }
                    }
                }
                ?>
                <div id="admin">
                    <h1>Sign up and start tracking</h1>
                    <p>Have an account? <a href="login.php">login </a>
                </div>
                </p>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group1">
                        <input type="text" placeholder="Name" name="name" value="<?php echo $name; ?>" required>
                        <span class="error"> * <?php echo $nameErr; ?> </span>
                    </div>

                    <div class="form-group1">
                        <input type="text" placeholder="Email" name="email" value="<?php echo $email; ?>" required>
                        <span class="error"> * <?php echo $emailErr; ?> </span>
                    </div>

                    <div class="form-group1">
                        <input type="password" placeholder="password" name="password" value="<?php echo $pass; ?>"
                            required>
                        <span class="error"> * <?php echo $passErr; ?> </span>
                    </div>

                    <div class="form-btn">
                        <input type="submit" name="submit" value="Register ">
                    </div>
                </form>
            </body>
</body>

</html>