<?php

// Array of students and their scores
$students = [
    "Ali" => 85,
    "Sara" => 92,
    "Ahmed" => 76,
    "Ayesha" => 65,
    "Usman" => 48
];

// Function to calculate grades
function calculateGrade($score) {

    if ($score >= 90) {
        return "A+";
    }
    elseif ($score >= 80) {
        return "A";
    }
    elseif ($score >= 70) {
        return "B";
    }
    elseif ($score >= 60) {
        return "C";
    }
    elseif ($score >= 50) {
        return "D";
    }
    else {
        return "F";
    }
}

// Calculate total and average
$total = array_sum($students);
$average = $total / count($students);

include 'header.php';
?><div class="container"><h2>Student Results</h2>

<table>
    <tr>
        <th>Student Name</th>
        <th>Score</th>
        <th>Grade</th>
    </tr>

    <?php foreach ($students as $name => $score): ?>

    <tr>
        <td><?php echo $name; ?></td>
        <td><?php echo $score; ?></td>
        <td><?php echo calculateGrade($score); ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<div class="average">
    Class Average:
    <?php echo number_format($average, 2); ?>%
</div>

</div><?php include 'footer.php'; ?>