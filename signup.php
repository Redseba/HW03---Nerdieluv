<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="nerdieluv.css">
</head>
<body>
    <?php
        require_once("common.php");
        banner();
    ?>
    
<form action="signup-submit.php" method="POST">
    <fieldset>
        <legend>New User Signup:</legend>
        <label class="left" for="name">Name:</label>
        <input type="text" id="name" name="name"><br>

        <label class="left" for="gender">Gender:</label>
        <input type="radio" name="gender" value="M">Male
        <input type="radio" name="gender" value="F">Female<br>

        <label class="left" for="age">Age:</label>
        <input type="text" id="age" name="age"><br>

        <label class="left" for="type">Personality type:</label>
        <input type="text" id="type" name="type"> <a href="https://www.humanmetrics.com/personality">(Don't know your type?)</a> <br>

        <label class="left" for="OS">Favorite OS:</label>
        <select name="OS" id="OS">
            <option value="Windows">Windows</option>
            <option value="Mac OS X">Mac OS X</option>
            <option value="Linux">Linux</option>
        </select><br>

        <label class="left" for="min">Seeking age:</label>
        <input type="text" id="min" name="min" placeholder="min"> to 
        <input type="text" id="max" name="max" placeholder="max"><br>

        <input type="submit" value="Sign Up">

    </fieldset>
</form>

    <?php footer(); ?>
</body>
</html>