<?php
// Name: Oppong Desmond Kwesi | Student ID: 22476642 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '22476642', 'Name' => 'Oppong Desmond Kwesi', 'Lab 1' => 18, 'Lab 2' => 17],
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Lab 1' => 16, 'Lab 2' => 19],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Lab 1' => 14, 'Lab 2' => 15],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-28'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}