<?php
// Name: Anefo Nash 
// Student ID: 22480962
// Question 4: Abstraction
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
        // Markdown needs a line of dashes under the column names
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            // A bare | would start a new column, so escape it
            $cells[] = str_replace('|', '\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // The blank line ends the table before the footer text
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}