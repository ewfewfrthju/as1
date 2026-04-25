<?php

$students = [
    ["name" => "Ahmad", "grade" => 95, "age" => 20],
    ["name" => "Lina", "grade" => 85, "age" => 21],
    ["name" => "Omar", "grade" => 75, "age" => 19],
    ["name" => "Sara", "grade" => 65, "age" => 22],
    ["name" => "Ali", "grade" => 50, "age" => 20]
];

function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    elseif ($grade >= 80) return "جيد جدا";
    elseif ($grade >= 70) return "جيد";
    elseif ($grade >= 60) return "مقبول";
    else return "راسب";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>قائمة الطلاب</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>الاسم</th>
        <th>الدرجة</th>
        <th>العمر</th>
        <th>الحالة</th>
    </tr>

    <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["grade"]; ?></td>
            <td><?php echo $student["age"]; ?></td>
            <td><?php echo calculateStatus($student["grade"]); ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>