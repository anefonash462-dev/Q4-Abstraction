<?php
// Name: Anefo Nash 
// Student ID: 22480962
// Question 4: Abstraction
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
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $text = (string) $value;
            // Quote a value holding a comma, quote or line break; double any quotes
            if (preg_match('/[",\r\n]/', $text)) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $cells[] = $text;
        }
        return implode(',', $cells);
    }
}