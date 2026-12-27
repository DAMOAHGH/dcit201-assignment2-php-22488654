<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        $word = $count === 1 ? 'record' : 'records';
        return "$count $word. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException('Nothing to export: the rows are empty');
        }

        $columns = array_keys($rows[array_key_first($rows)]);
        $output = $this->formatHeader($columns) . "\n";
        foreach ($rows as $row) {
            if (array_keys($row) !== $columns) {
                throw new InvalidArgumentException('All rows must have the same columns');
            }
            $output .= $this->formatRow($row) . "\n";
        }
        $output .= $this->formatFooter(count($rows)) . "\n";

        return $output;
    }
}
