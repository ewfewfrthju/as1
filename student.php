<?php

// مصفوفة الطلاب (associative array)
$students = [
    "student1" => ["name" => "Ahmad", "grade" => 92, "age" => 20],
    "student2" => ["name" => "Lina", "grade" => 85, "age" => 21],
    "student3" => ["name" => "Omar", "grade" => 73, "age" => 19],
    "student4" => ["name" => "Sara", "grade" => 67, "age" => 22],
    "student5" => ["name" => "Ali", "grade" => 55, "age" => 20]
];

// دالة باستخدام switch بدل if
function calculateStatus($grade) {
    switch (true) {
        case ($grade >= 90):
            return "ممتاز";
        case ($grade >= 80):
            return "جيد جدا";
        case ($grade >= 70):
            return "جيد";
        case ($grade >= 60):
            return "مقبول";
        default:
            return "راسب";
    }
}

// عرض البيانات
foreach ($students as $key => $student) {
    echo "الطالب: " . $student["name"] . "<br>";
    echo "الدرجة: " . $student["grade"] . "<br>";
    echo "العمر: " . $student["age"] . "<br>";
    echo "الحالة: " . calculateStatus($student["grade"]) . "<br>";
    echo "-------------------<br>";
}

?>