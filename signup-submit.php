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
    
    <h1>Thank You!</h1>
    Welcome to NerdieLuv, <?php echo $_POST["name"]; ?><br>
    Now <a href="index.php">log in to see your matches!</a>   

    <?php
    $myFile = fopen("singles.txt", "a") or die("unable to open file");
    $newUser = "{$_POST['name']}, {$_POST['gender']}, {$_POST['age']}, {$_POST['type']}, {$_POST['OS']}, {$_POST['min']}, {$_POST['max']}";
    fwrite($myFile, $newUser);
    fclose($myFile);
    ?>

    <?php footer(); ?>
</body>
</html>