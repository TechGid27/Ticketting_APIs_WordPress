<?php

return [
    'main' => [
        'page_title' => 'Ticket Management',
        'menu_title' => 'Tickets',
        'capability' => 'tm_read_ticket',
        'menu_slug' => 'tm-dashboard',
        'icon' => 'dashicons-tickets-alt',
        'position' => 25,
    ],
    'submenus' => [
        [
            'page_title' => 'Review Requests',
            'menu_title' => 'Review Requests',
            'capability' => 'tm_manage_tickets',
            'menu_slug' => 'tm-accept-requests',
            'controller' => 'Admin\\TicketController@acceptRequests',
        ],
        [
            'page_title' => 'My Tickets',
            'menu_title' => 'My Tickets',
            'capability' => 'tm_read_ticket',
            'menu_slug' => 'tm-my-tickets',
            'controller' => 'Admin\\TicketController@myTickets',
        ],
        [
            'page_title' => 'All Tickets',
            'menu_title' => 'All Tickets',
            'capability' => 'tm_read_ticket',
            'menu_slug' => 'tm-tickets',
            'controller' => 'Admin\\TicketController@index',
        ],
        [
            'page_title' => 'Add New Ticket',
            'menu_title' => 'Add New',
            'capability' => 'tm_manage_tickets',
            'menu_slug' => 'tm-tickets-create',
            'controller' => 'Admin\\TicketController@create',
        ],
        [
            'page_title' => 'Categories',
            'menu_title' => 'Categories',
            'capability' => 'tm_manage_categories',
            'menu_slug' => 'tm-categories',
            'controller' => 'Admin\\CategoryController@index',
        ],
        [
            'page_title' => 'Departments',
            'menu_title' => 'Departments',
            'capability' => 'tm_manage_departments',
            'menu_slug' => 'tm-departments',
            'controller' => 'Admin\\DepartmentController@index',
        ],
        [
            'page_title' => 'Knowledgebase',
            'menu_title' => 'Knowledgebase',
            'capability' => 'tm_manage_knowledgebase',
            'menu_slug' => 'tm-knowledgebase',
            'controller' => 'Admin\\KnowledgebaseController@index',
        ],
        [
            'page_title' => 'Agents',
            'menu_title' => 'Agents',
            'capability' => 'tm_manage_departments',
            'menu_slug' => 'tm-agents',
            'controller' => 'Admin\\AgentController@index',
        ],
        [
            'page_title' => 'Import Tickets',
            'menu_title' => 'Import',
            'capability' => 'tm_manage_tickets',
            'menu_slug' => 'tm-import',
            'controller' => 'Admin\\ImportController@index',
        ],
        [
            'page_title' => 'Settings',
            'menu_title' => 'Settings',
            'capability' => 'tm_manage_settings',
            'menu_slug' => 'tm-settings',
            'controller' => 'Admin\\SettingsController@index',
        ],
    ],
];
