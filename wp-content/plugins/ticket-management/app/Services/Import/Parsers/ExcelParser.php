<?php

namespace TicketManagement\Services\Import\Parsers;

class ExcelParser
{
    private $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function parse()
    {
        $ext = strtolower(pathinfo($this->path, PATHINFO_EXTENSION));

        if ($ext === 'csv') {
            return $this->parseCsv();
        }

        if (in_array($ext, ['xlsx', 'xls'])) {
            return $this->parseXlsx();
        }

        throw new \RuntimeException("Unsupported file format: .{$ext}");
    }

    private function parseCsv()
    {
        $rows = [];
        $handle = fopen($this->path, 'r');
        if (!$handle) {
            throw new \RuntimeException('Cannot open CSV file.');
        }

        $headers = null;
        while (($line = fgetcsv($handle)) !== false) {
            $line = array_map('trim', $line);
            if ($headers === null) {
                $headers = $line;
                continue;
            }
            if (count($line) === count($headers)) {
                $rows[] = array_combine($headers, $line);
            }
        }
        fclose($handle);

        return $rows;
    }

    private function parseXlsx()
    {
        if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
            throw new \RuntimeException(
                'PhpSpreadsheet is required for Excel files. Run: composer require phpoffice/phpspreadsheet'
            );
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($this->path);
        $worksheet = $spreadsheet->getActiveSheet();
        $data = $worksheet->toArray();

        if (empty($data)) {
            return [];
        }

        $headers = array_map('trim', $data[0]);
        $rows = [];

        for ($i = 1; $i < count($data); $i++) {
            $row = array_map('trim', $data[$i]);
            if (count($row) === count($headers)) {
                $rows[] = array_combine($headers, $row);
            }
        }

        return $rows;
    }

    public function getHeaders()
    {
        $ext = strtolower(pathinfo($this->path, PATHINFO_EXTENSION));

        if ($ext === 'csv') {
            $handle = fopen($this->path, 'r');
            if (!$handle) {
                return [];
            }
            $headers = fgetcsv($handle);
            fclose($handle);
            return $headers ? array_map('trim', $headers) : [];
        }

        if (in_array($ext, ['xlsx', 'xls'])) {
            if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                return [];
            }
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($this->path);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();
            if (!empty($data)) {
                return array_map('trim', $data[0]);
            }
        }

        return [];
    }
}
