<?php

return [
    'version' => TM_VERSION,
    'name' => 'Ticket Management',
    'db_version' => 4,
    'tables' => [
        'tickets' => 'tm_tickets',
        'categories' => 'tm_categories',
        'departments' => 'tm_departments',
        'worklog' => 'tm_worklog',
        'attachments' => 'tm_attachments',
    ],
    'post_types' => [
        'ticket' => 'tm_ticket',
        'kb_article' => 'tm_kb_article',
    ],
    'taxonomies' => [
        'ticket_category' => 'tm_ticket_category',
        'ticket_department' => 'tm_ticket_department',
        'kb_category' => 'tm_kb_category',
    ],
    'capabilities' => [
        'ticket_agent',
        'ticket_manager',
        'ticket_customer',
    ],
];
