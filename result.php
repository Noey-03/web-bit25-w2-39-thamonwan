<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>เส้นรอบรูปสามเหลี่ยม</title>
</head>
<body>
    

    <!-- <?php
        $student_name = $_POST["student_name"];
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        echo "ชื่อนักศึกษา : " . $student_name . "<br>";
        echo "คะแนนช่อง 1 : " . $num1 . "<br>";
        echo "คะแนนช่อง 2 : " . $num2 . "<br>";

        $total = $num1 + $num2;
        echo "คะแนนรวม : " . $total . "<br>";
    ?> -->


<div class="result-container">
    <?php
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];
        $num3 = $_POST["num3"];

        $total = $num1 + $num2 + $num3;
        echo"💗ผลการคำนวณ💗" . "<br>";
        echo "เส้นรอบรูปสามเหลี่ยม : " . $total . "<br>";

    ?>
</div>
    
    <a href="index.php">กลับไปหน้าแรก</a>



</body>
</html>