<?php
// config/api.php - Secure API Configuration

/**
 * IMPORTANT:
 * 1. Never commit this file to version control
 * 2. Add to .gitignore: /config/api.php
 * 3. For production, use environment variables instead of hardcoded values
 */

return [
    'unsplash' => [
        'key' => 'PjWo6RZLKNy81wIvUMG4FjNEqL_oVTj8_tVEEpUON6Q',
        'endpoint' => 'https://api.unsplash.com'
    ],
    
    'gemini' => [
        'key' => 'AIzaSyA5DSLgexrpa50LDnfIJrhu6uCKza-uotU',
        'endpoint' => 'https://generativelanguage.googleapis.com/v1beta'
    ],
    
    'booking' => [
        'key' => '613be94c75mshd53941d6af8f8abp1425b1jsn5d9cb1623c16',
        'host' => 'booking-com15.p.rapidapi.com',
        'endpoint' => 'https://booking-com15.p.rapidapi.com/api/v1'
    ],
    
    'serpapi' => [
        'key' => '383b675c65d9273a7300eda753eda375b8b9fbd34c70b9b1f8f84b564994348f',
        'endpoint' => 'https://serpapi.com/search.json'
    ]
];