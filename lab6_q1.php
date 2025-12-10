<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q1</title>
</head>
<body>
    <?php
        // (a) Name
        $name = "NUR SHAEIRA BINTI ZULFADLY";
        // (b) Matric Number
        $matric_number = "AI230036";r
        // (c) Course
        $course = "Computer Science (Software Engineering)"; 
        // (d) Year of Study
        $year_of_study = 3; 
        // (e) Address
        $address = "No2, Pt Jelutong, 78000, Hongdae, Japan"; 
    ?>

    <h2>Student Details</h2>
    <table border="1" style="width:50%; border-collapse: collapse; text-align: left;">
        <tr>
            <th style="padding: 8px;">Detail</th>
            <th style="padding: 8px;">Value</th>
        </tr>
        <tr>
            <td style="padding: 8px;">Name</td>
            <td style="padding: 8px;"><?php echo "$name"; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;">Matric Number</td>
            <td style="padding: 8px;"><?php echo "$matric_number"; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;">Course</td>
            <td style="padding: 8px;"><?php echo "$course"; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;">Year of Study</td>
            <td style="padding: 8px;"><?php echo "$year_of_study"; ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;">Address</td>
            <td style="padding: 8px;"><?php echo "$address"; ?></td>
        </tr>
    </table>

</body>
</html>