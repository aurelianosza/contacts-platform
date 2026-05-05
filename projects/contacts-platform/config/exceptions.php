<?php

use App\Models\Contact;

return [
    'models' => [
        Contact::class => [
            'name' => 'Contact',
            'index_route' => 'contacts.index',
        ]
    ]
];
