<?php
// Minimal seed data for the encyclopedia.
// Each plant has: id, name, regions, provinces, municipalities, description.

return [
    [
        'id' => 'mangifera-indica',
        'name' => 'Mangga (Mango)',
        'description' => 'Isang pangkaraniwang puno sa Pilipinas. Kilala sa matamis nitong prutas.',
        'regions' => ['CALABARZON'],
        'provinces' => ['Cavite'],
        'municipalities' => ['Dasmariñas'],
    ],
    [
        'id' => 'gmelina-arborea',
        'name' => 'Tindalo (Gmelina)',
        'description' => 'Mabilis tumubo na puno na madalas gamitin sa reforestation.',
        'regions' => ['Bicol Region'],
        'provinces' => ['Camarines Sur'],
        'municipalities' => ['Naga City'],
    ],
];
