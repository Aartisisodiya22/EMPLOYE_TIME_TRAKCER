<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple HTML HomePage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Sriracha&display=swap');

    body {
        margin: 0;
        box-sizing: border-box;
    }

    /* CSS for header */
    .header {
        display: flex;
        align-items: center;
        padding: 10px 50px;
        justify-content: space-between;
        background-color: #0077b6;
        box-shadow: 0 9px 30px rgba(0, 0, 0, 0.10);
        z-index: 999;
        position: sticky;
        top: 0;
        left: 0;
    }

    #navbar {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #navbar li {
        list-style: none;
        padding: 0 20px;
        position: relative;
    }



    .header .logo {
        font-size: 25px;
        font-family: 'Sriracha', cursive;
        color: #000;
        text-decoration: none;
        margin-left: 30px;
    }

    .nav-items {
        display: flex;
        justify-content: space-around;
        align-items: center;
        /* background-color: #f5f5f5; */
        margin-right: 20px;
    }

    .nav-items a {
        text-decoration: none;
        font-size: 20px;
        font-weight: 600;
        color: #fff;
        transition: 0.3s ease;
    }

    #navbar li a:hover,
    #navbar li a.active {
        color: #fb6f92;
    }

    #navbar li a.active ::after,
    #navbar li a:hover::after {
        content: "";
        width: 30%;
        height: 2px;
        background-color: #fb6f92;
        position: absolute;
        bottom: -4px;
        left: 20px;
    }

    .nav-item option {
        background-color: #f5f5f6
    }
    </style>
</head>

<body>
    <header class="header">
        <a href="index.php" class="logo"><img src="images/download.png" width="150" height="100"
                alt="Italian Trulli"></a>
        <nav class="nav-items">
            <ul id="navbar">
                <li><a href="demo.php">demo</a></li>
                <li><a href="features.php">features</a></li>
                <li><a href="login.php">login</a></li>
        </nav>
    </header>
    <main>

    </main>


</body>

</html>