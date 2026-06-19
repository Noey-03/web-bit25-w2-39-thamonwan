<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>เส้นรอบรูปสามเหลี่ยม</title>
</head>
<body>
    <h1>เส้นรอบรูปสามเหลี่ยม</h1>
    <p>งานที่2 ธมลวรรณ เลขที่ 39</p>
    <!--คะแนนช่อง 1 = 10 -->
    <!--คะแนนช่อง 2 = 10 -->
    <!-- คะแนนรวม = คะแนน 1 + คะแนน 2 -->
    <!-- output. = input1 + input2 -->
    <!-- 18.    = 10     + 8 -->

    <!-- ข้อมูลจะส่งไปที่ไหน.       ส่งแบบไหน -->
    <!-- <form action="result.php" method="post">
        <label>ชื่อนักศึกษา</label>
        <input type="text" name="student_name"> <br>

        <label for="">คะแนนช่อง 1</label>
        <input type="number" name="num1"> <br>

        <label for="">คะแนนช่อง 2</label>
        <input type="number" name="num2"> <br>
        
        <button>คำนวณ</button>
    </form>   --> 

    
    <form action="result.php" method="post">
        <label>ด้าน1</label>
        <input type="number" name="num1"> <br>

        <label for="">ด้าน2</label>
        <input type="number" name="num2"> <br>

        <label for="">ด้าน3</label>
        <input type="number" name="num3"> <br>
        
        <button>คำนวณ</button>
    
</body>
</html>