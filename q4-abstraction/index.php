<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 4: Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
    [
        "Student ID" => "22466192",
        "Name" => "John",
        "Score" => 85
    ],
    [
        "Student ID" => "22466193",
        "Name" => "Mary",
        "Score" => 76
    ],
    [
        "Student ID" => "22466194",
        "Name" => "Peter",
        "Score" => 92
    ]
];

$date = date("Y-m-d");

$csvExporter = new CsvExporter("Student Scores Report", $date);
$markdownExporter = new MarkdownExporter("Student Scores Report", $date);

echo "===== CSV REPORT =====\n\n";
echo $csvExporter->export($rows);

echo "\n\n===== MARKDOWN REPORT =====\n\n";
echo $markdownExporter->export($rows);

echo "\n\n===== SAVING REPORTS =====\n";

$csvPath = saveReport($csvExporter, $rows, "student_scores");
$markdownPath = saveReport($markdownExporter, $rows, "student_scores");

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $error) {
    echo "Error: " . $error->getMessage() . "\n";
}

echo "\n===== END OF REPORT =====\n";