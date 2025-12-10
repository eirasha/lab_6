<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
</head>
<body>

    <?php
        /**
        * * @param int|float $width The width of the rectangle.
         * @param int|float $height The height of the rectangle.
         * @return int|float The calculated area.
         */
        function calculateArea($width, $height) {
            $area = $width * $height;
            return $area; // calculated area
        }

        // 1. Define the values you want to use
        $rect_width = 4;
        $rect_height = 2;

        // 2. Call the function with the chosen values
        $result_area = calculateArea($rect_width, $rect_height);
    ?>

    <p>
        The area of a rectangle with a width of <?php echo $rect_width; ?> and <?php echo $rect_height; ?> is <?php echo $result_area; ?>
    </p>

</body>
</html>