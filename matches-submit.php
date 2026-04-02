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
    
    <?php
        $fileContents = file_get_contents("singles.txt");
         
        if(strpos($fileContents, $_GET["name"]) === False) {
            echo "Please return to the front page to <a href='index.php'>sign up</a>";
            exit;
        }

        $lines = file("singles.txt");

        foreach ($lines as $line) {
            $person = explode(",", $line);
            
            if ($person[0] === $_GET['name']) {
                $uGender = $person[1];
                $uAge    = $person[2];
                $uType   = $person[3];
                $uOS     = $person[4];
                $uMin    = $person[5];
                $uMax    = $person[6];
                break;
            }
        }

        function matchCheck($uGender, $uAge, $uType, $uOS, $uMin, $uMax, $possibleMatch) {
            $name   = $possibleMatch[0];
            $gender = $possibleMatch[1];
            $age    = $possibleMatch[2];
            $type   = $possibleMatch[3];
            $OS     = $possibleMatch[4];
            $min    = $possibleMatch[5];
            $max    = $possibleMatch[6];

            if ($uGender === $gender) {
                return False;
            }

            if (($age < $uMin || $age > $uMax) || ($uAge < $min || $uAge > $max)) {
                return False;
            }

            if ($uOS !== $OS) {
                return False;
            }

            $counter = 0;
            for ($i = 0; $i <= 3; $i++) {
                if ($uType[$i] === $type[$i]) {
                    $counter += 1;
                }
            }

            if ($counter < 1) {
                    return False;
            }
                
            return [$name, $gender, $age, $type, $OS, $min, $max];

        }

        function displayMatch($result) {
            $name = $result[0];
            $gender = $result[1];
            $age = $result[2];
            $type = $result[3];
            $OS = $result[4];

            echo "<div class='match'>";
            echo "<img src='images/profile.png' alt='test'>";
                echo "<div>";
                    echo "<p>$name</p>";
                    echo "<ul>
                            <li><strong>gender:</strong> $gender</li>
                            <li><strong>age:</strong> $age</li>
                            <li><strong>type:</strong> $type</li>
                            <li><strong>OS:</strong> $OS</li>
                        </ul>";
                echo "</div>";
            echo "</div>";
        }

        foreach ($lines as $line) {
            $person = explode(",", $line);
            $result = matchCheck($uGender, $uAge, $uType, $uOS, $uMin, $uMax, $person);

            if ($result !== False) {
                displayMatch($result);
            }
        }
    ?>

    <?php footer(); ?>
</body>
</html>