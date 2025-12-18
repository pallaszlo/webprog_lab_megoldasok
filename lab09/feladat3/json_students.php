<?php
$student_json = '[
    {"name":"Kis Janos", "age":"15", "school":"Marton Aron"},
    {"name":"Nagy Peter", "age":"16", "school":"Tamasi"},
    {"name":"Egy Anna", "age":"16", "school":"Kos Karoly"}
]';

$students = json_decode($student_json, true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hallgatók</title>
</head>
<body>
    <h2>Hallgatók listája</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Sorszám</th>
            <th>Név</th>
            <th>Életkor</th>
            <th>Iskola</th>
        </tr>
        <?php $i = 1; foreach ($students as $student): ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['age']; ?></td>
                <td><?php echo $student['school']; ?></td>
            </tr>
            <?php $i++; endforeach; ?>
    </table>
</body>
</html>
