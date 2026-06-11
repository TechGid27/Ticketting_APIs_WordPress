<?php

return [
    'statuses' => [
        'new' => [
            'label' => 'New',
            'color' => '#6b7280',
            'icon' => 'dashicons-flag',
        ],
        'open' => [
            'label' => 'Open',
            'color' => '#3b82f6',
            'icon' => 'dashicons-unlock',
        ],
        'in_progress' => [
            'label' => 'In Progress',
            'color' => '#f59e0b',
            'icon' => 'dashicons-update',
        ],
        'on_hold' => [
            'label' => 'On Hold',
            'color' => '#8b5cf6',
            'icon' => 'dashicons-controls-pause',
        ],
        'resolved' => [
            'label' => 'Resolved',
            'color' => '#10b981',
            'icon' => 'dashicons-yes-alt',
        ],
        'closed' => [
            'label' => 'Closed',
            'color' => '#6b7280',
            'icon' => 'dashicons-lock',
        ],
    ],
    'transitions' => [
        'new' => ['in_progress', 'closed'],
        'in_progress' => ['on_hold', 'resolved', 'new', 'closed'],
        'on_hold' => ['in_progress', 'resolved', 'closed'],
        'resolved' => ['closed', 'in_progress'],
        'closed' => ['open'],
    ],
    'default_status' => 'new',
    'default_priority' => 'medium',
    'priorities' => [
        'low' => ['label' => 'Low', 'color' => '#9ca3af', 'order' => 1],
        'medium' => ['label' => 'Medium', 'color' => '#3b82f6', 'order' => 2],
        'high' => ['label' => 'High', 'color' => '#f59e0b', 'order' => 3],
        'critical' => ['label' => 'Critical', 'color' => '#ef4444', 'order' => 4],
    ],
];
