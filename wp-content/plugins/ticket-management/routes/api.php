<?php

use TicketManagement\Controllers\Api\TicketApiController;
use TicketManagement\Controllers\Api\CategoryApiController;
use TicketManagement\Controllers\Api\DepartmentApiController;
use TicketManagement\Controllers\Api\KnowledgebaseApiController;
use TicketManagement\Controllers\Api\AuthApiController;

return [
    'namespace' => 'tm/v1',
    'routes' => [
        'tickets' => [
            'GET' => [TicketApiController::class, 'index'],
            'POST' => [TicketApiController::class, 'store'],
        ],
        'tickets/(?P<id>\d+)' => [
            'GET' => [TicketApiController::class, 'show'],
            'PUT' => [TicketApiController::class, 'update'],
            'DELETE' => [TicketApiController::class, 'destroy'],
        ],
        'tickets/(?P<id>\d+)/reply' => [
            'POST' => [TicketApiController::class, 'reply'],
        ],
        'tickets/(?P<id>\d+)/status' => [
            'PATCH' => [TicketApiController::class, 'updateStatus'],
        ],
        'tickets/(?P<id>\d+)/assign' => [
            'POST' => [TicketApiController::class, 'assign'],
        ],
        'categories' => [
            'GET' => [CategoryApiController::class, 'index'],
            'POST' => [CategoryApiController::class, 'store'],
        ],
        'categories/(?P<id>\d+)' => [
            'GET' => [CategoryApiController::class, 'show'],
            'PUT' => [CategoryApiController::class, 'update'],
            'DELETE' => [CategoryApiController::class, 'destroy'],
        ],
        'categories/tree' => [
            'GET' => [CategoryApiController::class, 'tree'],
        ],
        'departments' => [
            'GET' => [DepartmentApiController::class, 'index'],
            'POST' => [DepartmentApiController::class, 'store'],
        ],
        'departments/(?P<id>\d+)' => [
            'GET' => [DepartmentApiController::class, 'show'],
            'PUT' => [DepartmentApiController::class, 'update'],
            'DELETE' => [DepartmentApiController::class, 'destroy'],
        ],
        'departments/(?P<id>\d+)/agents' => [
            'POST' => [DepartmentApiController::class, 'assignAgent'],
            'DELETE' => [DepartmentApiController::class, 'removeAgent'],
        ],
        'knowledgebase' => [
            'GET' => [KnowledgebaseApiController::class, 'index'],
            'POST' => [KnowledgebaseApiController::class, 'store'],
        ],
        'knowledgebase/suggest' => [
            'GET' => [KnowledgebaseApiController::class, 'suggest'],
        ],
        'knowledgebase/(?P<id>\d+)' => [
            'GET' => [KnowledgebaseApiController::class, 'show'],
            'PUT' => [KnowledgebaseApiController::class, 'update'],
            'DELETE' => [KnowledgebaseApiController::class, 'destroy'],
        ],
        'auth/me' => [
            'GET' => [AuthApiController::class, 'me'],
        ],
    ],
];
