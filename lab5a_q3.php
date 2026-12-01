
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

    <?php
        function calculateArea($width, $length) {
            return $width * $length;
        }

        $width = 7;
        $length = 3;

        $area = calculateArea($width, $length);
    ?>

    <p>
        <strong>
            <?php
                echo "The area of a rectangle with a width of $width and a length of $length is $area.";
            ?>
        </strong>
    </p>

</body>
</html>
