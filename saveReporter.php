<?php
// Name: Anefo Nash 
// Student ID: 22480962
// Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // Third argument true also creates any missing parent folders
    if (!is_dir('output') && !mkdir('output', 0755, true)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = "output/$basename." . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }

    return $path;
}