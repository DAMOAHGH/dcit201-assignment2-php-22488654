<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $separator = array_map(fn ($c) => '---', $columns);

        return "# {$this->title}\n\n"
            . $this->toTableLine($columns) . "\n"
            . $this->toTableLine($separator);
    }

    protected function formatRow(array $row): string
    {
        return $this->toTableLine(array_values($row));
    }

    // Blank line first, otherwise Markdown reads the footer as one more table row
    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }

    private function toTableLine(array $cells): string
    {
        $safe = array_map(fn ($cell) => str_replace('|', '\|', (string) $cell), $cells);

        return '| ' . implode(' | ', $safe) . ' |';
    }
}
