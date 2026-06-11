<?php

return [
    'shortcodes' => [
        'tm_submit_ticket' => [
            'controller' => 'Frontend\\TicketController',
            'method' => 'submitForm',
        ],
        'tm_my_tickets' => [
            'controller' => 'Frontend\\TicketController',
            'method' => 'myTickets',
        ],
        'tm_ticket_detail' => [
            'controller' => 'Frontend\\TicketController',
            'method' => 'ticketDetail',
        ],
        'tm_knowledgebase' => [
            'controller' => 'Frontend\\KnowledgebaseController',
            'method' => 'index',
        ],
        'tm_kb_search' => [
            'controller' => 'Frontend\\KnowledgebaseController',
            'method' => 'search',
        ],
        'tm_ticket_stats' => [
            'controller' => 'Frontend\\TicketController',
            'method' => 'stats',
        ],
    ],
];
