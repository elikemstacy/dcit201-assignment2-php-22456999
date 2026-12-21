<?php
declare(strict_types=1);

/*
 * Name: Stacy Loglo Elikem
 * Student ID: 22456999
 * Question 1: Encapsulation (Student Academic Record) - test program
 */
require_once __DIR__ . '/StudentRecord.php';

function yn(bool $value): string
{
    return $value ? 'true' : 'false';
}

$ama = new StudentRecord('22456999', '  Ama Mensah  ');
echo 'Created: ' . $ama->studentId . ' - "' . $ama->getName() . '"' . PHP_EOL;

echo PHP_EOL . '--- Valid scores ---' . PHP_EOL;
echo 'Add DCIT 201 = 85.5: ' . yn($ama->addScore('DCIT 201', 85.5)) . PHP_EOL;
echo 'Add DCIT 203 = 72: ' . yn($ama->addScore('DCIT 203', 72)) . PHP_EOL;
echo 'Add MATH 121 = 58: ' . yn($ama->addScore('MATH 121', 58)) . PHP_EOL;
echo 'Add UGRC 110 = 47: ' . yn($ama->addScore('UGRC 110', 47)) . PHP_EOL;
echo 'Add STAT 111 = 30: ' . yn($ama->addScore('STAT 111', 30)) . PHP_EOL;
echo 'Courses: ' . $ama->getCourseCount() . PHP_EOL;

echo PHP_EOL . '--- Invalid scores (all should be false) ---' . PHP_EOL;
echo 'Add DCIT 205 = 101 (above 100): ' . yn($ama->addScore('DCIT 205', 101)) . PHP_EOL;
echo 'Add DCIT 205 = -5 (below 0): ' . yn($ama->addScore('DCIT 205', -5)) . PHP_EOL;
echo 'Add DCIT 201 = 90 (duplicate course): ' . yn($ama->addScore('DCIT 201', 90)) . PHP_EOL;
echo 'Add dcit 205 = 60 (small letters): ' . yn($ama->addScore('dcit 205', 60)) . PHP_EOL;
echo 'Add DCIT205 = 60 (no space): ' . yn($ama->addScore('DCIT205', 60)) . PHP_EOL;
echo 'Add DCIT 20 = 60 (only 2 digits): ' . yn($ama->addScore('DCIT 20', 60)) . PHP_EOL;
echo 'Courses (still the same): ' . $ama->getCourseCount() . PHP_EOL;

echo PHP_EOL . '--- Average and grades ---' . PHP_EOL;
echo 'Average: ' . $ama->getAverage() . PHP_EOL;
echo 'DCIT 201 (85.5): ' . $ama->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 203 (72): ' . $ama->getGrade('DCIT 203') . PHP_EOL;
echo 'MATH 121 (58): ' . $ama->getGrade('MATH 121') . PHP_EOL;
echo 'UGRC 110 (47): ' . $ama->getGrade('UGRC 110') . PHP_EOL;
echo 'STAT 111 (30): ' . $ama->getGrade('STAT 111') . PHP_EOL;
echo 'DCIT 999 (not added): ' . $ama->getGrade('DCIT 999') . PHP_EOL;

$empty = new StudentRecord('11112222', 'Kofi Boateng');
echo 'Average with no scores: ' . $empty->getAverage() . PHP_EOL;

echo PHP_EOL . '--- Every grade boundary ---' . PHP_EOL;
$boundaries = new StudentRecord('33334444', 'Boundary Test');
$testScores = [100, 80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0];
foreach ($testScores as $i => $s) {
    $code = 'TEST ' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
    $boundaries->addScore($code, (float) $s);
    echo 'Score ' . $s . ': ' . $boundaries->getGrade($code) . PHP_EOL;
}

echo PHP_EOL . '--- Things that must fail ---' . PHP_EOL;

try {
    $ama->setName('   ');
    echo 'Empty name was accepted - unexpected!' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'setName with spaces only: ' . $e->getMessage() . PHP_EOL;
}
echo 'Name is still: "' . $ama->getName() . '"' . PHP_EOL;

foreach (['1234567', '123456789', '1234abcd'] as $badId) {
    try {
        new StudentRecord($badId, 'Test');
        echo 'ID ' . $badId . ' was accepted - unexpected!' . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo 'New record with ID ' . $badId . ': ' . $e->getMessage() . PHP_EOL;
    }
}

try {
    echo $ama->scores;
    echo 'Read scores - unexpected!' . PHP_EOL;
} catch (Error $e) {
    echo 'Read $ama->scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $ama->scores = ['DCIT 201' => 100];
    echo 'Changed scores - unexpected!' . PHP_EOL;
} catch (Error $e) {
    echo 'Write $ama->scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $ama->studentId = '99999999';
    echo 'Changed student ID - unexpected!' . PHP_EOL;
} catch (Error $e) {
    echo 'Change $ama->studentId: ' . $e->getMessage() . PHP_EOL;
}
echo 'Student ID is still: ' . $ama->studentId . PHP_EOL;
