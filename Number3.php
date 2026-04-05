<?php
$marks = [];
$gpa = [];
$grades = [];
$sgpa = 0;

function getGrade($mark) {
    if ($mark >= 80) return ["A", 4.0];
    elseif ($mark >= 70) return ["A-", 3.7];
    elseif ($mark >= 60) return ["B+", 3.3];
    elseif ($mark >= 50) return ["B", 3.0];
    else return ["F", 0.0];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marks = [
        $_POST['m1'],
        $_POST['m2'],
        $_POST['m3'],
        $_POST['m4'],
        $_POST['m5']
    ];

    foreach ($marks as $m) {
        list($grade, $point) = getGrade($m);
        $grades[] = $grade;
        $gpa[] = $point;
    }

    $sgpa = array_sum($gpa) / count($gpa);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grade Sheet</title>
    <link rel="stylesheet" href="./style23.css">
</head>
<body>

<!-- FORM -->
<form method="post">
    <h3>Enter Marks</h3>
    Subject 1: <input type="number" name="m1" value="<?php echo isset($_POST['m1']) ? $_POST['m1'] : ''; ?>" required><br><br>
    Subject 2: <input type="number" name="m2" value="<?php echo isset($_POST['m1']) ? $_POST['m1'] : ''; ?>" required><br><br>
    Subject 3: <input type="number" name="m3" value="<?php echo isset($_POST['m1']) ? $_POST['m1'] : ''; ?>" required><br><br>
    Subject 4: <input type="number" name="m4" value="<?php echo isset($_POST['m1']) ? $_POST['m1'] : ''; ?>" required><br><br>
    Subject 5: <input type="number" name="m5" value="<?php echo isset($_POST['m1']) ? $_POST['m1'] : ''; ?>" required><br><br>
    <button type="submit">Generate Marksheet</button>
</form>

<?php if (!empty($marks)) { ?>

<div class="header">
    <img src="./images/tu logo.jpeg" alt="">
    <p>Tribhuvan University <br>
    Faculty of Humanities and Social Sciences <br>
    Office of the Dean</p>
</div>

<div class="container">
    <table>
        <tr>
            <td><b>Name of Student:</b> Suhana Shakya</td>
            <td><b>Level:</b> Bachelor</td>
        </tr>
        <tr>
            <td><b>T.U. Regd. No.:</b></td>
            <td><b>Exam Roll no:</b>3802299</td>
        </tr>
        <tr>
            <td><b>Campus:</b> Padmakanya Multiple Campus</td>
            <td><b>Semester/Batch:</b>1/2024</td>
        </tr>
        <tr>
            <td><b>Subject:</b> BCA</td>
            <td><b>Exam held in:</b>March,2025</td>
        </tr>
    </table>
</div>

<div class="main">
    <table class="marks">
        <tr>
            <th>Code no.</th>
            <th>Course title</th>
            <th>Cr. hrs.</th>
            <th>GPA</th>
            <th>Grade</th>
        </tr>

        <tr>
            <td>CACS101</td>
            <td>Computer Fundamentals</td>
            <td>4</td>
            <td><?php echo $gpa[0]; ?></td>
            <td><?php echo $grades[0]; ?></td>
        </tr>

        <tr>
            <td>CASO102</td>
            <td>Society and Technology</td>
            <td>3</td>
            <td><?php echo $gpa[1]; ?></td>
            <td><?php echo $grades[1]; ?></td>
        </tr>

        <tr>
            <td>CAEN103</td>
            <td>English I</td>
            <td>3</td>
            <td><?php echo $gpa[2]; ?></td>
            <td><?php echo $grades[2]; ?></td>
        </tr>

        <tr>
            <td>CAMT104</td>
            <td>Mathematics I</td>
            <td>3</td>
            <td><?php echo $gpa[3]; ?></td>
            <td><?php echo $grades[3]; ?></td>
        </tr>

        <tr>
            <td>CACS105</td>
            <td>Digital Logic</td>
            <td>3</td>
            <td><?php echo $gpa[4]; ?></td>
            <td><?php echo $grades[4]; ?></td>
        </tr>
    </table>
</div>

<div class="sgpa">
    <strong>SGPA: <?php echo number_format($sgpa, 2); ?></strong>
</div>

<?php } ?>

</body>
</html>