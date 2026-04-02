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
    
    <form action="matches-submit.php" method="GET">
        <fieldset>
            <legend>Returning User:</legend>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name"><br>

            <input type="submit" value="View My Matches">

        </fieldset>
    </form>

    <?php footer(); ?>
</body>
</html>