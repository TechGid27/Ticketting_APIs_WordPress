<?php

return [
    'dashboard' => [
        'controller' => 'Admin\\DashboardController',
        'method' => 'index',
    ],
    'accept-requests' => [
        'index' => ['controller' => 'Admin\\TicketController', 'method' => 'acceptRequests'],
    ],
    'my-tickets' => [
        'index' => ['controller' => 'Admin\\TicketController', 'method' => 'myTickets'],
        'show' => ['controller' => 'Admin\\TicketController', 'method' => 'show'],
    ],
    'tickets' => [
        'index' => ['controller' => 'Admin\\TicketController', 'method' => 'index'],
        'create' => ['controller' => 'Admin\\TicketController', 'method' => 'create'],
        'edit' => ['controller' => 'Admin\\TicketController', 'method' => 'edit'],
        'show' => ['controller' => 'Admin\\TicketController', 'method' => 'show'],
    ],
    'categories' => [
        'index' => ['controller' => 'Admin\\CategoryController', 'method' => 'index'],
    ],
    'departments' => [
        'index' => ['controller' => 'Admin\\DepartmentController', 'method' => 'index'],
    ],
    'knowledgebase' => [
        'index' => ['controller' => 'Admin\\KnowledgebaseController', 'method' => 'index'],
    ],
    'agents' => [
        'index' => ['controller' => 'Admin\\AgentController', 'method' => 'index'],
    ],
    'import' => [
        'index' => ['controller' => 'Admin\\ImportController', 'method' => 'index'],
        'download-sample' => ['controller' => 'Admin\\ImportController', 'method' => 'downloadSample'],
    ],
    'settings' => [
        'index' => ['controller' => 'Admin\\SettingsController', 'method' => 'index'],
    ],
];
