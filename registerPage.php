<!DOCTYPE html>
<html>
    <head>
        <title>Register Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="overlay" style="display: flex; justify-content: center; align-items:center; flex-direction: column; row-gap: 10px; color: rgba(0,0,0,0.5);">
        <audio autoplay src="assets/Self Love (Spider-Man_ Across the Spider-Verse) (Metro Boomin & Coi Leray) - Metro Boomin, Coi Leray.flac"></audio>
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
                            <img src="assets/register.png" height="50px">
                        </div>
                        <form method="POST" action="register.php">
                            <div style="display: flex; flex-direction: column; padding: 10px">
                                <label class="inputLabel">Matric</label>
                                <input type="text" name="registerMatric">

                                <label class="inputLabel">Name</label>
                                <input type="text" name="registerName">

                                <label class="inputLabel">Password</label>
                                <input type="password" name="registerPassword">
                                
                                <label>Role</label>
                                <select name="registerRole">
                                    <option value="">Select a role</option>
                                    <option value="lecturer">Lecturer</option>
                                    <option value="student">Student</option>
                                </select>
                                    
                                </option>
                            </div>
                            <input type="submit" value="Register">
                        </form>
                        <div style="width: 100%;">
                            <button class="registerButton" onclick="window.location.href='index.php'">Go to Login</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>