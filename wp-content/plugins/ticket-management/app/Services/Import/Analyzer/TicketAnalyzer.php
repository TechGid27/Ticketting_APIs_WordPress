<?php

namespace TicketManagement\Services\Import\Analyzer;

class TicketAnalyzer
{
    private $columnMap = [
        'title' => ['title', 'subject', 'issue', 'summary', 'name', 'ticket title', 'heading'],
        'description' => ['description', 'body', 'message', 'details', 'content', 'issue details', 'text'],
        'priority' => ['priority', 'level', 'severity', 'urgent', 'importance'],
        'category' => ['category', 'type', 'topic', 'department category', 'classification'],
        'department' => ['department', 'team', 'group', 'dept', 'assigned department'],
        'status' => ['status', 'state', 'condition', 'ticket status'],
        'customer_email' => ['email', 'customer email', 'user email', 'client email', 'requester', 'reporter email'],
        'customer_name' => ['name', 'customer name', 'customer', 'requester name', 'user', 'client'],
    ];

    private $categoryService;
    private $departmentService;
    private $workflowService;

    public function __construct()
    {
        $this->categoryService = new \TicketManagement\Services\CategoryService();
        $this->departmentService = new \TicketManagement\Services\DepartmentService();
        $this->workflowService = new \TicketManagement\Services\WorkflowService();
    }

    public function autoMapColumns($headers)
    {
        $map = [];
        $lowerHeaders = array_map('strtolower', $headers);

        foreach ($this->columnMap as $field => $aliases) {
            foreach ($lowerHeaders as $i => $header) {
                if (in_array($header, $aliases, true)) {
                    $map[$field] = $i;
                    break;
                }
                foreach ($aliases as $alias) {
                    if (strpos($header, $alias) !== false) {
                        $map[$field] = $i;
                        break 2;
                    }
                }
            }
        }

        return $map;
    }

    public function analyze($rows, $columnMap)
    {
        $detected = [
            'category' => null,
            'department' => null,
            'priorities' => [],
            'statuses' => [],
            'total' => count($rows),
            'valid' => 0,
            'invalid' => 0,
            'errors' => [],
        ];

        $priorityCounts = [];
        $categoryCounts = [];

        foreach ($rows as $i => $row) {
            $errors = [];

            $title = $this->getField($row, $columnMap, 'title');
            $description = $this->getField($row, $columnMap, 'description');
            $priority = $this->getField($row, $columnMap, 'priority');

            if (empty($title) && empty($description)) {
                $detected['invalid']++;
                $detected['errors'][] = "Row " . ($i + 2) . ": Missing title and description";
                continue;
            }

            if (!empty($title)) {
                $detected['valid']++;
            }

            if (!empty($priority)) {
                $normalized = $this->normalizePriority($priority);
                $priorityCounts[$normalized] = ($priorityCounts[$normalized] ?? 0) + 1;
            }

            $categoryVal = $this->getField($row, $columnMap, 'category');
            if (!empty($categoryVal)) {
                $categoryCounts[$categoryVal] = ($categoryCounts[$categoryVal] ?? 0) + 1;
            }
        }

        if (!empty($priorityCounts)) {
            arsort($priorityCounts);
            $detected['priorities'] = $priorityCounts;
        }

        if (!empty($categoryCounts)) {
            arsort($categoryCounts);
            $detected['detected_categories'] = array_keys($categoryCounts);
        }

        return $detected;
    }

    public function enrichRows($rows, $columnMap)
    {
        $categories = $this->categoryService->getFlat();
        $categoryByName = [];
        foreach ($categories as $cat) {
            $categoryByName[strtolower($cat->name)] = $cat;
        }

        $departments = $this->departmentService->getAll();
        $deptByName = [];
        foreach ($departments as $d) {
            $deptByName[strtolower($d->name)] = $d;
        }

        $enriched = [];

        foreach ($rows as $row) {
            $title = $this->getField($row, $columnMap, 'title');
            $description = $this->getField($row, $columnMap, 'description');
            $priority = $this->getField($row, $columnMap, 'priority');
            $categoryVal = $this->getField($row, $columnMap, 'category');
            $deptVal = $this->getField($row, $columnMap, 'department');
            $email = $this->getField($row, $columnMap, 'customer_email');
            $name = $this->getField($row, $columnMap, 'customer_name');

            $matchedCategory = null;
            if (!empty($categoryVal)) {
                $key = strtolower(trim($categoryVal));
                if (isset($categoryByName[$key])) {
                    $matchedCategory = $categoryByName[$key];
                }
            }

            $matchedDept = null;
            if (!empty($deptVal)) {
                $key = strtolower(trim($deptVal));
                if (isset($deptByName[$key])) {
                    $matchedDept = $deptByName[$key];
                }
            }

            $enriched[] = [
                'title' => $title ?: 'No title',
                'description' => $description ?: '',
                'priority' => $this->normalizePriority($priority),
                'category_id' => $matchedCategory ? $matchedCategory->id : null,
                'category_name' => $matchedCategory ? $matchedCategory->name : ($categoryVal ?: ''),
                'department_id' => $matchedDept ? $matchedDept->id : null,
                'department_name' => $matchedDept ? $matchedDept->name : ($deptVal ?: ''),
                'customer_email' => $email ?: '',
                'customer_name' => $name ?: '',
            ];
        }

        return $enriched;
    }

    private function getField($row, $columnMap, $field)
    {
        if (!isset($columnMap[$field])) {
            return '';
        }
        $idx = $columnMap[$field];
        $values = array_values($row);
        return isset($values[$idx]) ? trim($values[$idx]) : '';
    }

    private function normalizePriority($value)
    {
        $value = strtolower(trim($value));
        $map = [
            'critical' => 'critical', 'crit' => 'critical', 'urgent' => 'critical', 'p1' => 'critical',
            'high' => 'high', 'p2' => 'high',
            'medium' => 'medium', 'med' => 'medium', 'normal' => 'medium', 'p3' => 'medium',
            'low' => 'low', 'p4' => 'low', 'minor' => 'low',
        ];

        return $map[$value] ?? 'medium';
    }

    public function suggestSample($filePath)
    {
        $parser = new \TicketManagement\Services\Import\Parsers\ExcelParser($filePath);
        $headers = $parser->getHeaders();
        $rows = $parser->parse();

        $columnMap = $this->autoMapColumns($headers);

        $analysis = $this->analyze($rows, $columnMap);
        $sample = array_slice($rows, 0, 5);
        $enriched = $this->enrichRows($rows, $columnMap);

        return [
            'headers' => $headers,
            'column_map' => $columnMap,
            'analysis' => $analysis,
            'sample' => $sample,
            'enriched_sample' => array_slice($enriched, 0, 5),
            'total_rows' => count($rows),
            'total_enriched' => count($enriched),
        ];
    }
}
