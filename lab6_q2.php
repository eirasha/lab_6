<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q2</title>
    <style>
       
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Student List</h2>

    <?php
        
        $students = [
            [
                'name'    => 'Alice',
                'program' => 'BIP',
                'age'     => 21
            ],
            [
                'name'    => 'Bob',
                'program' => 'BIS',
                'age'     => 20
            ],
            [
                'name'    => 'Raju',
                'program' => 'BIT',
                'age'     => 22
            ]
        ];
    ?>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Program</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody>
            <?php
                // Loop through each student array inside the $students array
                foreach ($students as $student) {
                    echo "<tr>";
                    // Display the values for each key (name, program, age)
                    echo "<td>" . $student['name'] . "</td>";
                    echo "<td>" . $student['program'] . "</td>";
                    echo "<td>" . $student['age'] . "</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>

</body>
</html>