<?php

namespace TicketManagement\Services\Import;

use TicketManagement\Services\Import\Parsers\ExcelParser;
use TicketManagement\Services\Import\Analyzer\TicketAnalyzer;
use TicketManagement\Services\TicketService;

class ImportService
{
    private $parser;
    private $analyzer;
    private $ticketService;

    public function __construct($filePath)
    {
        $this->parser = new ExcelParser($filePath);
        $this->analyzer = new TicketAnalyzer();
        $this->ticketService = new TicketService();
    }

    public function preview()
    {
        $headers = $this->parser->getHeaders();
        $rows = $this->parser->parse();
        $columnMap = $this->analyzer->autoMapColumns($headers);
        $analysis = $this->analyzer->analyze($rows, $columnMap);
        $enriched = $this->analyzer->enrichRows($rows, $columnMap);

        return [
            'headers' => $headers,
            'column_map' => $columnMap,
            'analysis' => $analysis,
            'sample' => array_slice($enriched, 0, 5),
            'total' => count($enriched),
        ];
    }

    public function import($columnOverrides = [], $defaults = [])
    {
        $rows = $this->parser->parse();
        $headers = $this->parser->getHeaders();
        $columnMap = $this->analyzer->autoMapColumns($headers);

        $columnMap = array_merge($columnMap, $columnOverrides);
        $enriched = $this->analyzer->enrichRows($rows, $columnMap);

        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($enriched as $i => $data) {
            try {
                $userId = $this->resolveUserId($data);

                $ticket = $this->ticketService->create([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'priority' => $data['priority'] ?? 'medium',
                    'category_id' => $data['category_id'] ?? ($defaults['category_id'] ?? null),
                    'department_id' => $data['department_id'] ?? ($defaults['department_id'] ?? null),
                    'source' => 'import',
                ], $userId);

                if (!empty($defaults['status'])) {
                    wp_update_post(['ID' => $ticket->post_id, 'post_status' => $defaults['status']]);
                }

                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = "Row " . ($i + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'total' => count($enriched),
            'errors' => $errors,
        ];
    }

    private function resolveUserId($data)
    {
        if (!empty($data['customer_email'])) {
            $user = get_user_by('email', $data['customer_email']);
            if ($user) {
                return $user->ID;
            }
        }

        $customer = get_user_by('login', 'ticket_customer');
        if ($customer) {
            return $customer->ID;
        }

        return get_current_user_id() ?: 1;
    }
}
