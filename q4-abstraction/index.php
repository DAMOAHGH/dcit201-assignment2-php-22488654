<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['id' => '10567890', 'name' => 'Kwaku Ofori', 'lab' => 'Lab 2', 'score' => 17.5],
    ['id' => '10567891', 'name' => 'Amina Seidu', 'lab' => 'Lab 2', 'score' => 19],
    ['id' => '10567892', 'name' => 'Boateng, Yaw', 'lab' => 'Lab 2', 'score' => 14],
    ['id' => '10567893', 'name' => 'Nana "Bee" Owusu', 'lab' => 'Lab 2', 'score' => 12.5],
];

$csv = new CsvExporter('DCIT 201 Lab 2 Scores', '2026-12-27');
$markdown = new MarkdownExporter('DCIT 201 Lab 2 Scores', '2026-12-27');

echo "CSV export (extension: {$csv->getFileExtension()})\n";
echo $csv->export($rows) . "\n";

echo "Markdown export (extension: {$markdown->getFileExtension()})\n";
echo $markdown->export($rows) . "\n";

echo "Saving\n";
echo '  ' . saveReport($csv, $rows, 'lab2_scores') . "\n";
echo '  ' . saveReport($markdown, $rows, 'lab2_scores') . "\n";

echo "\nCases that must fail\n";
try {
    $exporter = new ReportExporter('Title', '2026-12-27');
} catch (Error $e) {
    echo '  new ReportExporter: ' . $e->getMessage() . "\n";
}
try {
    $csv->export([]);
} catch (InvalidArgumentException $e) {
    echo '  No rows: ' . $e->getMessage() . "\n";
}
try {
    saveReport($markdown, $rows, '../outside');
} catch (InvalidArgumentException $e) {
    echo '  Unsafe file name: ' . $e->getMessage() . "\n";
}
