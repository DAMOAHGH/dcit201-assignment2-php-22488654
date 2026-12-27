<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
