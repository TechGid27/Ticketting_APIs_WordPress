<?php

return [
    'ticket_agent' => [
        'read' => true,
        'tm_read_ticket' => true,
        'tm_edit_ticket' => true,
        'tm_reply_ticket' => true,
        'tm_assign_ticket' => false,
        'tm_delete_ticket' => false,
        'tm_read_own_ticket' => true,
        'tm_manage_tickets' => false,
        'tm_manage_categories' => false,
        'tm_manage_departments' => false,
        'tm_manage_knowledgebase' => false,
    ],
    'ticket_manager' => [
        'read' => true,
        'tm_read_ticket' => true,
        'tm_edit_ticket' => true,
        'tm_reply_ticket' => true,
        'tm_assign_ticket' => true,
        'tm_delete_ticket' => true,
        'tm_read_own_ticket' => true,
        'tm_manage_tickets' => true,
        'tm_manage_categories' => true,
        'tm_manage_departments' => true,
        'tm_manage_settings' => true,
        'tm_manage_knowledgebase' => true,
        'tm_export_tickets' => true,
    ],
    'ticket_customer' => [
        'read' => true,
        'tm_submit_ticket' => true,
        'tm_read_own_ticket' => true,
        'tm_reply_own_ticket' => true,
        'tm_read_knowledgebase' => true,
    ],
];
