<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function report(string $label, bool $added): void
{
    echo sprintf("%-42s %s\n", $label, $added ? 'added' : 'REJECTED');
}

$student = new StudentRecord('10567890', "  Kwaku Ofori ");
echo 'Student: ' . $student->getName() . ' (' . $student->studentId . ")\n\n";

echo "Valid scores\n";
report('DCIT 201 = 91', $student->addScore('DCIT 201', 91));
report('DCIT 203 = 78.5', $student->addScore('DCIT 203', 78.5));
report('UGRC 110 = 66', $student->addScore('UGRC 110', 66));
report('MATH 121 = 52', $student->addScore('MATH 121', 52));
report('STAT 111 = 41', $student->addScore('STAT 111', 41));

echo "\nInvalid scores\n";
report('DCIT 205 = 101.5 (above 100)', $student->addScore('DCIT 205', 101.5));
report('DCIT 205 = -0.5 (below 0)', $student->addScore('DCIT 205', -0.5));
report('DCIT 201 = 60 (already added)', $student->addScore('DCIT 201', 60));
report('DCIT-205 (wrong format)', $student->addScore('DCIT-205', 60));
report('Dcit 205 (not capitals)', $student->addScore('Dcit 205', 60));
report('DCIT 20 (only 2 digits)', $student->addScore('DCIT 20', 60));

echo "\nSummary\n";
echo 'Courses recorded: ' . $student->getCourseCount() . "\n";
echo 'Average: ' . number_format($student->getAverage(), 2) . "\n";
echo 'Score for DCIT 203: ' . $student->getScore('DCIT 203') . "\n";
echo 'Score for CSCD 999: ' . var_export($student->getScore('CSCD 999'), true) . "\n";
foreach (['DCIT 201', 'DCIT 203', 'UGRC 110', 'MATH 121', 'STAT 111', 'CSCD 999'] as $code) {
    echo sprintf("%-10s grade %s\n", $code, $student->getGrade($code));
}
$nobody = new StudentRecord('20000002', 'No Scores Yet');
echo 'Average with no scores: ' . number_format($nobody->getAverage(), 2) . "\n";

echo "\nCases that must fail\n";
try {
    $student->setName("   \t ");
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('1056789A', 'Letter In Id');
} catch (InvalidArgumentException $e) {
    echo 'ID with a letter: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('105678901', 'Nine Digits');
} catch (InvalidArgumentException $e) {
    echo 'ID with 9 digits: ' . $e->getMessage() . "\n";
}
try {
    print_r($student->scores);
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . "\n";
}
try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . "\n";
}
