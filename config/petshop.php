<?php

return [
    // priority = darurat didahulukan | fifo = siapa datang duluan
    'strategy' => env('PETSHOP_QUEUE_STRATEGY', 'priority'),
];
