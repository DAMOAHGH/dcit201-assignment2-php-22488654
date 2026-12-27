<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (preg_match('/^[A-Za-z0-9_-]+$/D', $basename) !== 1) {
        throw new InvalidArgumentException('File name may only use letters, digits, - and _');
    }

    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));

    return $path;
}
