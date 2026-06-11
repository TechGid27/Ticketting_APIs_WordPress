<?php

namespace TicketManagement\Controllers\Admin;

use TicketManagement\Services\TicketService;

class DashboardController
{
    private $ticketService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
    }

    public function index()
    {
        $stats = $this->ticketService->getStats();
        $recentTickets = $this->ticketService->search('', 1, 5);

        ob_start();
        include TM_PLUGIN_DIR . 'resources/views/admin/dashboard.php';
        return ob_get_clean();
    }
}
