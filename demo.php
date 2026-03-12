<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple HTML HomePage</title>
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
        <main>
            <section id="hero">
                <h1> EXPLORE THE TIME TRACKER </h1>
                <h2> the over view of how<br> Time Tracker manage the team.</h2>
            </section>

            <section id="photo">
                <img src="images\time.png " alt="">
            </section>

            <section id="about-app">
                <div id="my-intro">
                    <h1>What is TIME-TRACKER ?</h1>
                    <p>TIME-TRACKER  is an automatic time tracking tool that will allow you to boost team productivity
                        without overworking your employees. Keep up with your team’s projects, absences, and workload
                        all in one place.

                        Take a look at our intro video to find out more about what DeskTime can do for you.</p>
                </div>

                <div class="video">

                    <video autoplay muted loop src="images\watermarked_preview.mp4"></video>
                </div>
        </main>
        </section>

        <footer class="footer">

            <?php      
        require_once "footer_page.php";   
        ?>
    </body>

</html>