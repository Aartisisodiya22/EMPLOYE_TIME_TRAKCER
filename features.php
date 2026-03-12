<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple HTML HomePage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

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

        #feature1 {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #feature1 img {
            width: 100%;
            height: auto;
            border-radius: 4px;

        }

        #feature1 div {
            padding: 40px;
        }

        #feature {
            display: flex;
            align-items: center;
            justify-content: space-around;
            flex-wrap: wrap;

            /* background-color: #f5f3f4; */

        }

        #feature .fe-box {
            width: 160px;
            text-align: center;
            padding: 25px 15px;
            /* box-shadow: 20px 20px 34px rgba(0, 0, 0, 0.03); */
            border: 1px solid #cce7d0;
            border-radius: 4px;
            margin: 15px 40px;
            background-color: #fff;
            font-weight: 600;
            padding: 11px 18px;
            background-color: transparent;
            cursor: pointer;
            border: 1px solid #fff;
            outline: none;
            transition: 0.2s;

        }

        #feature .fe-box:hover {
            box-shadow: 90px 90px 54px rgba(70, 62, 221, 0.1);
            letter-spacing: 4px;
            background-color: #0077b6;
            border: 1px solid #088178;

        }
        </style>
        <main>

            <section id="feature1">
                <div>
                    <h1> features to help
                        your team work more
                        effectively </h1>
                    <p>Explore the different ways how our time tracking features can
                        increase productivity, improve work processes, and, in the end, save you
                        both time and money.</p>


                </div>
                <div>
                    <img src="images\i2.avif.png " alt="">
                </div>

            </section>

            <section id="feature1">
                <div>
                    <img src="images\i2.png " alt="">
                </div>

                <div>
                    <h1>Employee Monitoring </h1>
                    <p>Track employee activities with Monitor Tab: keystrokes, mouse movements, screenshots, screen
                        recordings, audio tracking, and location tracking..</p>


                </div>


            </section>

            <section id="feature1">
                <div>
                    <h1> features to help
                        your team work more
                        effectively </h1>
                    <p>Explore the different ways how our time tracking features can
                        increase productivity, improve work processes, and, in the end, save you
                        both time and money.</p>


                </div>
                <div>
                    <img src="images\i3.webp " alt="">
                </div>

            </section>
            


        </main>

        <footer class="footer">

            <?php      
        require_once "footer_page.php";
        ?>
    </body>

</html>