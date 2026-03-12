<?php
ob_start();

session_start();
$islogin = ($_SESSION["name"]) ?? '';
// Check if user is logged in, if not redirect to login page
if ($islogin) {
    header("Location: admin/dashboard.php");
    exit;
}

// Include database connection file
require_once "database.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Tracker</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>
<style>
h1 {
    text-align-last: center;
    font-size: 50px;
    line-height: 64px;
    color: #222;
}

h2 {
    text-align-last: center;
    font-size: 46px;
    line-height: 45px;
    color: #222;
}

#photo {
    background-size: cover;
    background-position: top 60% right 0;
    padding: 0 80px;
    display: flex;
    /* flex-direction: column; */
    /* align-items: flex-start;
    
    */
    justify-content: center;
}

video {
    width: 80%;
    height: 140%;
    margin-top: 30px;
    /* border-radius: 20px; */
}

#about-app {
    display: flex;
    align-items: center;
    background-color: #f8f9fa;
    height: 400px;
    justify-content: space-between;
}

#my-intro {
    width: 80%
}

#hero {
    background-color: #caf0f8;
}
</style>
</head>
<main style="background-color:#caf0f8">

    <body>
        <?php      
        require_once "Header_page.php";
?>
        <style>
        h1 {
            text-align-last: center;
            font-size: 50px;
            line-height: 64px;
            color: #222;
        }

        h2 {
            text-align-last: center;
            font-size: 46px;
            line-height: 45px;
            color: #222;
        }


        #photo {
            background-size: cover;
            background-position: top 60% right 0;
            padding: 0 80px;
            display: flex;
            border-radius: 50px;
            /* flex-direction: column; */
            /* align-items: flex-start;
    
    */
            justify-content: center;
        }

        #photo img {
            border-radius: 50px;
        }

        video {
            width: 80%;
            height: 140%;
            margin-top: 30px;
            /* border-radius: 20px; */
        }

        #about-app {
            display: flex;
            align-items: center;
            background-color: #caf0f8;
            height: 400px;
            justify-content: space-between;
        }

        #my-intro {
            width: 80%
        }

        #my-intro p {
            padding-left: 30px;
            padding-right: 30px;

        }
        </style>