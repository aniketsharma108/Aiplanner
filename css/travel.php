<?php
session_start();

// Configuration
$serpapi_key = '383b675c65d9273a7300eda753eda375b8b9fbd34c70b9b1f8f84b564994348f';
$unsplash_key = 'YOUR_UNSPLASH_ACCESS_KEY'; // Get from https://unsplash.com/developers
$cache_dir = 'cache';
$default_image = 'https://source.unsplash.com/random/600x400/?travel';

// Get inputs with sensible defaults
$inputs = [
    'date' => $_POST['date'] ?? $_SESSION['date'] ?? date("Y-m-d"),
    'location' => $_POST['location'] ?? $_GET['location'] ?? $_SESSION['location'] ?? 'Kashmir',
    'plan_type' => $_POST['plan_type'] ?? $_GET['plan_type'] ?? $_SESSION['plan_type'] ?? 'manual',
    'budget' => (int)($_POST['budget'] ?? $_GET['budget'] ?? $_SESSION['budget'] ?? 10000),
    'days' => (int)($_POST['days'] ?? $_GET['days'] ?? $_SESSION['days'] ?? 2),
    'people' => (int)($_POST['people'] ?? $_GET['people'] ?? $_SESSION['people'] ?? 2),
    'travel_class' => $_POST['travel_class'] ?? $_GET['travel_class'] ?? $_SESSION['travel_class'] ?? 'midrange'
];

// Store in session
foreach ($inputs as $key => $value) {
    $_SESSION[$key] = $value;
}

// Helper functions
function ensureCacheDir() {
    global $cache_dir;
    if (!file_exists($cache_dir)) mkdir($cache_dir, 0755, true);
}

function fetchFromAPI($url, $cache_file, $expiry = 86400) {
    ensureCacheDir();
    
    // Use cached version if available and not expired
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < $expiry)) {
        return json_decode(file_get_contents($cache_file), true);
    }
    
    $response = @file_get_contents($url);
    if ($response === false) return null;
    
    $data = json_decode($response, true);
    if ($data) file_put_contents($cache_file, json_encode($data));
    
    return $data;
}

function getImageFromUnsplash($query, $location) {
    global $unsplash_key;
    $cache_file = "cache/unsplash_" . md5($query.$location) . ".json";
    
    if ($unsplash_key) {
        $url = "https://api.unsplash.com/search/photos?query=" . urlencode("$query $location") . 
               "&client_id=$unsplash_key&per_page=1&orientation=landscape";
        
        $data = fetchFromAPI($url, $cache_file, 604800); // Cache for 1 week
        
        if ($data && !empty($data['results'])) {
            return $data['results'][0]['urls']['regular'];
        }
    }
    
    // Fallback to basic Unsplash if API fails
    return "https://source.unsplash.com/600x400/?" . urlencode("$query,$location");
}

function getImageFromGoogle($query, $location) {
    global $serpapi_key;
    $cache_file = "cache/googleimg_" . md5($query.$location) . ".json";
    $url = "https://serpapi.com/search.json?q=" . urlencode("$query $location") . 
           "&engine=google&api_key=$serpapi_key&tbm=isch&ijn=0";
    
    $data = fetchFromAPI($url, $cache_file, 604800); // Cache for 1 week
    
    if ($data && !empty($data['images_results'])) {
        return $data['images_results'][0]['thumbnail'] ?? $default_image;
    }
    
    return getImageFromUnsplash($query, $location);
}

function getBestImage($query, $location) {
    // Try Google Images first (via SERP API)
    $image = getImageFromGoogle($query, $location);
    
    // If we didn't get a good image, try Unsplash directly
    if (strpos($image, 'source.unsplash.com') !== false) {
        $image = getImageFromUnsplash($query, $location);
    }
    
    return $image;
}

function fetchAttractions($location, $count = 6) {
    global $serpapi_key;
    $cache_file = "cache/attractions_" . md5($location) . ".json";
    $url = "https://serpapi.com/search.json?q=" . urlencode("top tourist attractions in $location") . 
           "&engine=google&api_key=$serpapi_key&num=$count";
    
    $data = fetchFromAPI($url, $cache_file);
    if (!$data || !isset($data['organic_results'])) return generateFallbackData("attraction", $location, $count);
    
    $results = [];
    foreach ($data['organic_results'] as $item) {
        $image = getBestImage($item['title'] ?? 'attraction', $location);
        
        $results[] = [
            'name' => htmlspecialchars($item['title'] ?? 'Attraction'),
            'desc' => htmlspecialchars($item['snippet'] ?? 'Popular tourist destination'),
            'img' => $image,
            'link' => $item['link'] ?? '#',
            'price' => rand(200, 1000)
        ];
    }
    
    return $results;
}

function fetchHotels($location, $travel_class = 'midrange') {
    $price_ranges = [
        'budget' => ['min' => 800, 'max' => 2000],
        'midrange' => ['min' => 2000, 'max' => 6000],
        'luxury' => ['min' => 6000, 'max' => 20000]
    ];
    
    $range = $price_ranges[$travel_class] ?? $price_ranges['midrange'];
    $hotels = [];
    
    for ($i = 1; $i <= 6; $i++) {
        $rating = rand(30, 50) / 10; // 3.0 to 5.0
        $price = rand($range['min'], $range['max']);
        $hotel_name = ucfirst($travel_class) . " Hotel $i";
        $image = getBestImage($hotel_name, $location);
        
        $hotels[] = [
            'name' => $hotel_name,
            'desc' => "Comfortable accommodation with great amenities",
            'img' => $image,
            'link' => '#',
            'price' => $price,
            'rating' => $rating,
            'class' => $travel_class
        ];
    }
    
    return $hotels;
}

function fetchRestaurants($location) {
    $restaurants = [];
    $cuisines = ['Italian', 'Indian', 'Chinese', 'Mexican', 'Continental', 'Local'];
    
    for ($i = 1; $i <= 6; $i++) {
        $cuisine = $cuisines[array_rand($cuisines)];
        $price = rand(300, 1500);
        $restaurant_name = "{$cuisine} Restaurant $i";
        $image = getBestImage($restaurant_name, $location);
        
        $restaurants[] = [
            'name' => $restaurant_name,
            'desc' => "Delicious $cuisine cuisine with local flavors",
            'img' => $image,
            'link' => '#',
            'price' => $price,
            'cuisine' => $cuisine
        ];
    }
    
    return $restaurants;
}

function fetchTransportation($location, $travel_class = 'midrange') {
    $transport = [];
    
    // Local transport
    $local_options = [
        ['name' => 'Auto Rickshaw', 'price' => 50, 'type' => 'local'],
        ['name' => 'Taxi', 'price' => 200, 'type' => 'local'],
        ['name' => 'Ola Cab', 'price' => 250, 'type' => 'local'],
        ['name' => 'Uber', 'price' => 300, 'type' => 'local'],
        ['name' => 'City Bus', 'price' => 20, 'type' => 'local'],
        ['name' => 'Metro', 'price' => 30, 'type' => 'local']
    ];
    
    // Long distance transport
    $long_distance = [
        [
            'name' => 'Economy Flight',
            'price' => 3000,
            'type' => 'flight',
            'class' => 'economy'
        ],
        [
            'name' => 'Business Class Flight',
            'price' => 10000,
            'type' => 'flight',
            'class' => 'business'
        ],
        [
            'name' => 'First Class Flight',
            'price' => 25000,
            'type' => 'flight',
            'class' => 'first'
        ],
        [
            'name' => 'Sleeper Train',
            'price' => 800,
            'type' => 'train',
            'class' => 'sleeper'
        ],
        [
            'name' => 'AC Train',
            'price' => 1500,
            'type' => 'train',
            'class' => 'ac'
        ],
        [
            'name' => 'Luxury Bus',
            'price' => 1200,
            'type' => 'bus',
            'class' => 'luxury'
        ]
    ];
    
    // Combine based on travel class
    if ($travel_class === 'budget') {
        $transport = array_merge(
            array_slice($local_options, 0, 4),
            array_slice($long_distance, 3, 3)
        );
    } elseif ($travel_class === 'luxury') {
        $transport = array_merge(
            array_slice($local_options, 2, 2),
            array_slice($long_distance, 0, 3)
        );
    } else {
        $transport = array_merge(
            array_slice($local_options, 1, 4),
            array_slice($long_distance, 1, 3)
        );
    }
    
    // Add images
    foreach ($transport as &$item) {
        $item['img'] = getBestImage($item['name'], $location);
        $item['link'] = '#';
        $item['desc'] = "Comfortable {$item['type']} option";
    }
    
    return $transport;
}

// ... [rest of your functions remain the same] ...

// Fetch all data
$attractions = fetchAttractions($inputs['location']);
$restaurants = fetchRestaurants($inputs['location']);
$hotels = fetchHotels($inputs['location'], $inputs['travel_class']);
$transport = fetchTransportation($inputs['location'], $inputs['travel_class']);

// Create AI plan if selected
$AI_plan = ($inputs['plan_type'] === 'ai') ? 
    createAIPlan($inputs, $attractions, $restaurants, $hotels, $transport) : 
    [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($inputs['location']) ?> Trip Plan - Travel Planner</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your existing CSS here */
        .lazy-img {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .lazy-img.loaded {
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- [Your existing HTML structure remains the same] -->
    
    <script>
    // Image lazy loading
    document.addEventListener("DOMContentLoaded", function() {
        const lazyImages = [].slice.call(document.querySelectorAll("img.lazy-img"));
        
        if ("IntersectionObserver" in window) {
            let lazyImageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        let lazyImage = entry.target;
                        lazyImage.src = lazyImage.dataset.src;
                        lazyImage.classList.add("loaded");
                        lazyImageObserver.unobserve(lazyImage);
                    }
                });
            });

            lazyImages.forEach(function(lazyImage) {
                lazyImageObserver.observe(lazyImage);
            });
        } else {
            // Fallback for browsers without IntersectionObserver
            lazyImages.forEach(function(lazyImage) {
                lazyImage.src = lazyImage.dataset.src;
                lazyImage.classList.add("loaded");
            });
        }
        
        // [Your existing JavaScript code]
    });
    </script>
</body>
</html>