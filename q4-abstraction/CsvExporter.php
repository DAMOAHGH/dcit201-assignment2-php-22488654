<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    // fputcsv adds quotes around values that contain commas, quotes or new lines
    private function toCsvLine(array $fields): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $fields, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim($line, "\r\n");
    }
}
