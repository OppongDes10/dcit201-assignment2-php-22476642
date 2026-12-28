<?php
// Name: Oppong Desmond Kwesi | Student ID: 22476642 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22476642', 'Oppong Desmond Kwesi');
echo "Record: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [
    ['DCIT 201', 85], ['MATH 223', 76.5], ['STAT 221', 62],
    ['DCIT 203', 105],   // above 100
    ['DCIT 201', 90],    // duplicate
    ['dcit201', 70],     // bad format
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'UGRC 150'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}