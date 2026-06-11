<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\Import\ImportService;
use TicketManagement\Services\CategoryService;
use TicketManagement\Services\DepartmentService;
use TicketManagement\Services\WorkflowService;

class ImportController
{
    private $categoryService;
    private $departmentService;
    private $workflowService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->departmentService = new DepartmentService();
        $this->workflowService = new WorkflowService();
    }

    public function index()
    {
        $categories = $this->categoryService->getFlat();
        $departments = $this->departmentService->getAll();
        $statuses = $this->workflowService->getAllStatuses();

        $result = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['import_file'])) {
            $result = $this->handleUpload();
        }

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/import.php';
        return ob_get_clean();
    }

    private function handleUpload()
    {
        if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'tm_import')) {
            return ['error' => __('Security check failed.', 'ticket-management')];
        }

        if (!current_user_can('tm_manage_tickets')) {
            return ['error' => __('Permission denied.', 'ticket-management')];
        }

        $file = $_FILES['import_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => __('Upload failed.', 'ticket-management')];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['csv', 'xlsx', 'xls'], true)) {
            return ['error' => __('Only CSV and Excel (.xlsx, .xls) files are supported.', 'ticket-management')];
        }

        $uploadDir = wp_upload_dir();
        $dest = $uploadDir['path'] . '/tm-import-' . uniqid() . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $dest);

        if (isset($_POST['confirm']) && $_POST['confirm'] === '1') {
            $service = new ImportService($dest);
            $defaults = [
                'category_id' => !empty($_POST['default_category']) ? (int) $_POST['default_category'] : null,
                'department_id' => !empty($_POST['default_department']) ? (int) $_POST['default_department'] : null,
                'status' => !empty($_POST['default_status']) ? sanitize_text_field($_POST['default_status']) : null,
            ];
            $result = $service->import([], $defaults);
            @unlink($dest);
            return $result;
        }

        $service = new ImportService($dest);
        $preview = $service->preview();

        return ['preview' => $preview, 'file' => basename($dest)];
    }

    public function downloadSample()
    {
        if (!class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            wp_die(__('PhpSpreadsheet is required for sample download.', 'ticket-management'));
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ticket Import Sample');

        $headers = ['Title', 'Description', 'Priority', 'Category', 'Department', 'Customer Email', 'Customer Name'];
        $rows = [
            ['Cannot access email', 'I forgot my password and cannot login', 'High', 'Technical', 'IT Support', 'juan@example.com', 'Juan Dela Cruz'],
            ['Request for invoice', 'Please send me the invoice for March', 'Low', 'Billing', 'Finance', 'maria@example.com', 'Maria Santos'],
            ['Website not loading', 'The homepage takes more than 10 seconds to load', 'Critical', 'Technical', 'IT Support', 'pedro@example.com', 'Pedro Reyes'],
        ];

        foreach ($headers as $col => $header) {
            $cell = $sheet->getCellByColumnAndRow($col + 1, 1);
            $cell->setValue($header);
            $cell->getStyle()->getFont()->setBold(true);
            $cell->getStyle()->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('3b82f6');
            $cell->getStyle()->getFont()->getColor()->setRGB('ffffff');
        }

        foreach ($rows as $rowIdx => $row) {
            foreach ($row as $colIdx => $value) {
                $sheet->getCellByColumnAndRow($colIdx + 1, $rowIdx + 2)->setValue($value);
            }
        }

        foreach (range(1, count($headers)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="tm-ticket-import-sample.xlsx"');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
