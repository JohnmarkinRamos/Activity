<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="POST">
        <h1>Student Information</h1>

        <label for="studentId">Student ID:</label>
        <input type="text" name="studentId" required>

        <label for="studentName">Student Name:</label>
        <input type="text" name="studentName" required>

        <label for="studentEmail">Student Email:</label>
        <input type="email" name="studentEmail" required>

        <label for="Year">Year Level:</label>
        <select name="Year" required>
            <option value="">Select Year</option>
            <option value="1ST YEAR">First Year</option>
            <option value="2ND YEAR">Second Year</option>
            <option value="3RD YEAR">Third Year</option>
            <option value="4TH YEAR">Fourth Year</option>
        </select>

        <label for="course">Course:</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="BSIT">BSIT</option>
            <option value="BSCS">BSCS</option>
            <option value="BSCpE">BSED</option>
            <option value="BSECE">BSHM</option>
        </select>

        <label>Gender:</label>
        <div class="radio-group">
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female" required> Female</label>
        </div>

        <label for="grade">Grade (Prelim, Midterm, Final):</label>
        <input type="text" name="grade" placeholder="e.g. 85, 88, 92" required>

        <input type="submit" value="Submit">
    </form>
</body>
</html>