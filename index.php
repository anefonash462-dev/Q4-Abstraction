<?php
// Name: Anefo Nash 
// Student ID: 22480962
// Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Owusu, Yaw', 'Score' => 64],
];

$title = 'Lab Scores';
$date = '2026-12-28';
$exporters = [new CsvExporter($title, $date), new MarkdownExporter($title, $date)];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

echo "-- Errors --\n";
try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}