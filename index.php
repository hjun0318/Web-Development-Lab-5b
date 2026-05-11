<!DOCTYPE html>
<html>
    <head>
        <title>Login Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="overlay" style="display: flex; justify-content: center; align-items:center; flex-direction: column; row-gap: 10px; color: rgba(0,0,0,0.5);">
        <div>
            <div class="videoBanner">
                <video autoplay muted loop class="video" src="assets/spider-verse.mp4"></video>
                <!-- <div class="overlay"></div> -->
                <div class="bannerContent">
                    <div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">
                        <img src="assets/spider2.png" width="200px">
                        <img src="assets/welcome.png" height="110px">
                    </div>
                    <div style="display: flex; flex-direction: column; row-gap: 15px">
                        <div style="display: flex; justify-content: center; ">
                            <img src="assets/login.png" height="50px">
                        </div>
                        <form method="POST" action="login.php">
                            <div style="display: flex; flex-direction: column; padding: 10px">
                                <label class="inputLabel">Matric</label>
                                <input type="text" name="matric">
                                <label class="inputLabel">Password</label>
                                <input type="password" name="password"> 
                            </div>
                                <input type="submit" value="Login">
                        </form>
                        <div style="width: 100%;">
                            <button class="registerButton" onclick="window.location.href='registerPage.php'">Go to Register</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>