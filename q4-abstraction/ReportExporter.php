<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 4: Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->title . "\n"
                . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}