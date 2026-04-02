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

    <strong>Welcome!</strong><br>

    <ul>
        <li>
            <a href="signup.php">
                <img src="images/sign.png" alt="icon" />
                Sign up for a new account
            </a><br>
            <a href="matches.php">
                <img src="images/heart.png" alt="icon" />
                Check your matches
            </a>

		</li>
	</ul><br>

    <?php footer(); ?>
</body>
</html>