<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleaned = trim($name);
        if ($cleaned === '') {
            throw new InvalidArgumentException('Name must not be empty');
        }
        $this->name = $cleaned;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $codeIsValid = preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode) === 1;
        $scoreIsValid = $score >= 0.0 && $score <= 100.0;
        $isNew = !isset($this->scores[$courseCode]);

        if (!$codeIsValid || !$scoreIsValid || !$isNew) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        return $count === 0 ? 0.0 : round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
