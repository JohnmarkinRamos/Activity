<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = $_POST['studentId'];
    $studentName = $_POST['studentName'];
    $studentEmail = $_POST['studentEmail'];
    $Year = $_POST['Year'];
    $course = $_POST['course'];
    $gender = $_POST['gender'];
    $grade = $_POST['grade'];

   
    $gradesArray = array_map('trim', explode(',', $grade));
    $gradesArray = array_map('floatval', $gradesArray);

  
    $prelim  = $gradesArray[0] ?? 0;
    $midterm = $gradesArray[1] ?? 0;
    $final   = $gradesArray[2] ?? 0;

   
    $finalGrade = ($prelim * 0.20) + ($midterm * 0.20) + ($final * 0.60);
    $finalGrade = round($finalGrade, 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .result-card {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 420px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 25px;
        }
        p {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            margin: 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.95rem;
            color: #34495e;
        }
        p strong {
            color: #2c3e50;
        }
        p:last-child {
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #3498db;
            font-size: 1.1rem;
        }
        p:last-child strong,
        p:last-child {
            color: #2980b9;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="result-card">
        <h1>Student Information</h1>
        <p><strong>Student ID:</strong> <span><?php echo $studentId; ?></span></p>
        <p><strong>Student Name:</strong> <span><?php echo $studentName; ?></span></p>
        <p><strong>Student Email:</strong> <span><?php echo $studentEmail; ?></span></p>
        <p><strong>Year Level:</strong> <span><?php echo $Year; ?></span></p>
        <p><strong>Course:</strong> <span><?php echo $course; ?></span></p>
        <p><strong>Gender:</strong> <span><?php echo $gender; ?></span></p>
        <p><strong>Grade:</strong> <span><?php echo $finalGrade; ?></span></p>
    </div>
</body>
</html>