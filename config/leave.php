<?php

return [
    'types' => [
        'annual' => [
            'label' => 'Annual leave',
            'days' => (int) env('LEAVE_ANNUAL_DAYS', 20),
        ],
        'sick' => [
            'label' => 'Sick leave',
            'days' => (int) env('LEAVE_SICK_DAYS', 10),
        ],
        'personal' => [
            'label' => 'Personal leave',
            'days' => (int) env('LEAVE_PERSONAL_DAYS', 5),
        ],
        'other' => [
            'label' => 'Other leave',
            'days' => (int) env('LEAVE_OTHER_DAYS', 0),
        ],
    ],
];
