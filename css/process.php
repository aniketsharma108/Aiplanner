<?php
session_start();
$serpapi_key = "0b3b4cd32086f5b4407de8e071f2d318725263c4cbbcfe1a85bd2eb8bba8e39c"; // Replace with your key
$gemini_api_key = "AIzaSyCL81gCUUuBmWcftBeN9MTolSYApeQYxCI"; // Replace with your Gemini API key

// Get all parameters from POST or GET
$location = isset($_POST["location"]) ? trim($_POST["location"]) : (isset($_GET["location"]) ? trim($_GET["location"]) : "");
$date = isset($_POST["date"]) ? $_POST["date"] : (isset($_GET["date"]) ? $_GET["date"] : "");
$days = isset($_POST["days"]) ? $_POST["days"] : (isset($_GET["days"]) ? $_GET["days"] : "");
$people = isset($_POST["people"]) ? $_POST["people"] : (isset($_GET["people"]) ? $_GET["people"] : 1);
$budget = isset($_POST["budget"]) ? $_POST["budget"] : (isset($_GET["budget"]) ? $_GET["budget"] : "");
$mode = isset($_GET["mode"]) ? $_GET["mode"] : "manual"; // 'manual' or 'ai'

// Only show error if location is empty AND we're not switching modes
if (empty($location) && !isset($_GET['mode'])) {
    echo "<h2 style='text-align:center; color:red;'>Please enter a location.</h2>";
    exit;
}

function fetchData($query) {
    global $serpapi_key;
    $url = "https://serpapi.com/search.json?q=" . urlencode($query) . "&engine=google&api_key=$serpapi_key";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $results = [];
    if (!empty($data['organic_results'])) {
        foreach ($data['organic_results'] as $result) {
            $title = $result['title'] ?? "Unknown";
            $link = $result['link'] ?? "#";
            $snippet = $result['snippet'] ?? "No description available.";
            $thumbnail = $result['thumbnail'] ?? "https://source.unsplash.com/400x300/?" . urlencode($query);
            preg_match('/₹(\d+)/', $snippet, $priceMatch);
            $price = isset($priceMatch[1]) ? $priceMatch[1] : rand(300, 1200);
            $results[] = [
                "name" => $title,
                "desc" => $snippet,
                "img" => $thumbnail,
                "link" => $link,
                "price" => $price
            ];
            if (count($results) >= 8) break;
        }
    }
    return $results;
}

function generateAIPlan($location, $days, $people, $budget) {
    global $gemini_api_key;
    
    $prompt = "Create a detailed $days-day travel itinerary for $location for $people people with a budget of ₹$budget. 
    Include daily schedules with time slots, attractions to visit, recommended hotels, restaurants, 
    and transportation options. Format the response as an HTML table with columns for Day, Time, Activity, 
    Location, and Estimated Cost. Make sure to keep costs within the budget.";
    
    $url = "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=$gemini_api_key";
    
    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ];
    
    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
        ],
    ];
    
    $context  = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    
    if ($response === FALSE) {
        return "<p>Unable to generate AI plan at this time. Please try the manual planning mode or check back later.</p>";
    }
    
    $result = json_decode($response, true);
    
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        return $result['candidates'][0]['content']['parts'][0]['text'];
    } else {
        return "<p>We couldn't generate an AI plan for your trip. Here's a sample itinerary you can customize:</p>
        <table class='ai-plan-table'>
            <tr><th>Day</th><th>Time</th><th>Activity</th><th>Location</th><th>Estimated Cost</th></tr>
            <tr><td>1</td><td>9:00 AM</td><td>Check-in at hotel</td><td>Your selected hotel</td><td>₹0 (already paid)</td></tr>
            <tr><td>1</td><td>12:00 PM</td><td>Lunch at local restaurant</td><td>Near your hotel</td><td>₹300 per person</td></tr>
            <tr><td>1</td><td>2:00 PM</td><td>Visit local market</td><td>City center</td><td>₹100 (transport)</td></tr>
            <tr><td>2</td><td>9:00 AM</td><td>Visit famous attraction</td><td>Top attraction in $location</td><td>₹500 per person</td></tr>
        </table>";
    }
}

// Only fetch data if location is not empty
if (!empty($location)) {
    $hotels = fetchData("best hotels in $location");
    $transport = fetchData("transport options in $location");
    $places = fetchData("top tourist attractions in $location");
    $food = fetchData("famous street food in $location");

    if ($mode === 'ai') {
        $ai_plan = generateAIPlan($location, $days, $people, $budget);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Travel Planner | Explore <?php echo htmlspecialchars($location); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <!-- Your existing CSS link here -->
   <style>
        :root {
            --primary: #4361ee;
            --primary-light: #3a86ff;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --success: #4cc9f0;
            --warning: #f72585;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Loader */
        #loader-wrapper {
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: white;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid rgba(67, 97, 238, 0.2);
            border-top: 8px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loader-text {
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--dark);
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header-subtitle {
            font-size: 1.1rem;
            font-weight: 400;
            opacity: 0.9;
        }

        /* Trip Summary */
        .trip-summary {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border-radius: 8px;
            background: rgba(67, 97, 238, 0.05);
        }

        .summary-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .summary-label {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }

        .summary-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        /* Total Cost */
        .total-cost {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            text-align: center;
            border-left: 4px solid var(--primary);
        }

        .total-label {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .total-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Sections */
        .section {
            margin-bottom: 3rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.1rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }

        .card-badge i {
            margin-right: 0.25rem;
            color: var(--primary);
        }

        .card-content {
            padding: 1.25rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .card-description {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .card-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background: rgba(67, 97, 238, 0.1);
        }

        .btn i {
            margin-right: 0.5rem;
        }

        /* AI Plan Styles */
        .ai-plan-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
        }

        .ai-plan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .ai-plan-table th, 
        .ai-plan-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .ai-plan-table th {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        .ai-plan-table tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        /* PDF Download Button */
        .pdf-download {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1rem;
        }

        /* Mode Toggle */
        .mode-toggle {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .toggle-btn {
            padding: 0.75rem 1.5rem;
            background: white;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .toggle-btn:first-child {
            border-radius: 8px 0 0 8px;
        }

        .toggle-btn:last-child {
            border-radius: 0 8px 8px 0;
        }

        .toggle-btn.active {
            background: var(--primary);
            color: white;
        }

        /* Back Button */
        .back-btn-container {
            text-align: center;
            margin: 2rem 0;
        }

        /* Custom Checkbox */
        .custom-checkbox {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 20px;
            height: 20px;
            opacity: 0;
            z-index: 1;
            cursor: pointer;
        }

        .custom-checkbox + label {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 20px;
            height: 20px;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 4px;
            cursor: pointer;
            transition: var(--transition);
        }

        .custom-checkbox:checked + label {
            background: var(--primary);
        }

        .custom-checkbox:checked + label::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-title {
                font-size: 2rem;
            }
            
            .trip-summary {
                grid-template-columns: 1fr 1fr;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
            }
            
            .ai-plan-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

<!-- LOADER -->
<div id="loader-wrapper">
    <div class="spinner"></div>
    <div class="loader-text">Planning your trip to <?php echo htmlspecialchars($location); ?>...</div>
</div>

<header>
    <div class="container">
        <h1 class="header-title">Travel Planner</h1>
        <p class="header-subtitle">Your perfect trip to <?php echo htmlspecialchars($location); ?></p>
    </div>
</header>

<div class="container">
    <!-- Mode Toggle - Only at Top -->
    <div class="mode-toggle">
        <button class="toggle-btn <?php echo $mode === 'manual' ? 'active' : ''; ?>" onclick="switchMode('manual')">
            <i class="fas fa-edit"></i> Manual Plan
        </button>
        <button class="toggle-btn <?php echo $mode === 'ai' ? 'active' : ''; ?>" onclick="switchMode('ai')">
            <i class="fas fa-robot"></i> AI Plan
        </button>
    </div>

    <!-- Trip Summary -->
    <div class="trip-summary">
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="summary-label">Destination</div>
            <div class="summary-value"><?php echo htmlspecialchars($location); ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="far fa-calendar-alt"></i></div>
            <div class="summary-label">Travel Date</div>
            <div class="summary-value"><?php echo htmlspecialchars($date); ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="far fa-clock"></i></div>
            <div class="summary-label">Duration</div>
            <div class="summary-value"><?php echo htmlspecialchars($days); ?> Days</div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-users"></i></div>
            <div class="summary-label">Travelers</div>
            <div class="summary-value"><?php echo htmlspecialchars($people); ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-wallet"></i></div>
            <div class="summary-label">Budget</div>
            <div class="summary-value">₹<?php echo htmlspecialchars($budget); ?></div>
        </div>
    </div>

    <!-- Total Cost -->
    <div class="total-cost">
        <div class="total-label">Estimated Total Cost</div>
        <div class="total-value" id="totalPrice">₹0</div>
    </div>

    <?php if ($mode === 'ai'): ?>
        <!-- AI Plan -->
        <div class="ai-plan-container" id="ai-plan-content">
            <div class="section-header">
                <div class="section-icon"><i class="fas fa-robot"></i></div>
                <h2 class="section-title">AI-Generated Travel Plan</h2>
            </div>
            
            <div class="pdf-download">
                <button class="btn btn-primary" onclick="generatePDF()">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
            </div>
            
            <?php echo $ai_plan; ?>
        </div>

        <!-- Back Button -->
        <div class="back-btn-container">
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    <?php else: ?>
        <!-- Manual Plan Sections -->
        <!-- PLACES -->
        <section class="section">
            <div class="section-header">
                <div class="section-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h2 class="section-title">Attractions</h2>
            </div>
            <div class="cards-grid">
                <?php foreach ($places as $item): ?>
                    <div class="card">
                        <img src="<?php echo $item['img']; ?>" alt="Place" class="card-image">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="card-description"><?php echo htmlspecialchars($item['desc']); ?></p>
                            <div class="card-actions">
                                <a href="<?php echo $item['link']; ?>" class="btn btn-primary" target="_blank">
                                    <i class="fas fa-directions"></i> Explore
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- HOTELS -->
        <section class="section">
            <div class="section-header">
                <div class="section-icon"><i class="fas fa-hotel"></i></div>
                <h2 class="section-title">Accommodations</h2>
            </div>
            <div class="cards-grid">
                <?php foreach ($hotels as $item): ?>
                    <div class="card">
                        <input type="checkbox" class="custom-checkbox" id="hotel-<?php echo $item['name']; ?>" onchange="togglePrice(this, <?php echo $item['price']; ?>)">
                        <label for="hotel-<?php echo $item['name']; ?>"></label>
                        <img src="<?php echo $item['img']; ?>" alt="Hotel" class="card-image">
                        <div class="card-badge"><i class="fas fa-rupee-sign"></i> <?php echo $item['price']; ?>/night</div>
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="card-description"><?php echo htmlspecialchars($item['desc']); ?></p>
                            <div class="card-actions">
                                <a href="<?php echo $item['link']; ?>" class="btn btn-outline" target="_blank">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>
                                <a href="<?php echo $item['link']; ?>" class="btn btn-primary" target="_blank">
                                    <i class="fas fa-bookmark"></i> Book
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- FOODS -->
        <section class="section">
            <div class="section-header">
                <div class="section-icon"><i class="fas fa-utensils"></i></div>
                <h2 class="section-title">Dining</h2>
            </div>
            <div class="cards-grid">
                <?php foreach ($food as $item): ?>
                    <div class="card">
                        <input type="checkbox" class="custom-checkbox" id="food-<?php echo $item['name']; ?>" onchange="togglePrice(this, <?php echo $item['price']; ?>)">
                        <label for="food-<?php echo $item['name']; ?>"></label>
                        <img src="<?php echo $item['img']; ?>" alt="Food" class="card-image">
                        <div class="card-badge"><i class="fas fa-rupee-sign"></i> <?php echo $item['price']; ?></div>
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="card-description"><?php echo htmlspecialchars($item['desc']); ?></p>
                            <div class="card-actions">
                                <a href="<?php echo $item['link']; ?>" class="btn btn-outline" target="_blank">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>
                                <a href="<?php echo $item['link']; ?>" class="btn btn-primary" target="_blank">
                                    <i class="fas fa-map-marker-alt"></i> Find
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- TRANSPORT -->
        <section class="section">
            <div class="section-header">
                <div class="section-icon"><i class="fas fa-bus"></i></div>
                <h2 class="section-title">Transportation</h2>
            </div>
            <div class="cards-grid">
                <?php foreach ($transport as $item): ?>
                    <div class="card">
                        <input type="checkbox" class="custom-checkbox" id="transport-<?php echo $item['name']; ?>" onchange="togglePrice(this, <?php echo $item['price']; ?>)">
                        <label for="transport-<?php echo $item['name']; ?>"></label>
                        <img src="<?php echo $item['img']; ?>" alt="Transport" class="card-image">
                        <div class="card-badge"><i class="fas fa-rupee-sign"></i> <?php echo $item['price']; ?></div>
                        <div class="card-content">
                            <h3 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="card-description"><?php echo htmlspecialchars($item['desc']); ?></p>
                            <div class="card-actions">
                                <a href="<?php echo $item['link']; ?>" class="btn btn-outline" target="_blank">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>
                                <a href="<?php echo $item['link']; ?>" class="btn btn-primary" target="_blank">
                                    <i class="fas fa-ticket-alt"></i> Book
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Back Button -->
        <div class="back-btn-container">
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Hide loader when page loads
    window.addEventListener('load', function() {
        document.getElementById("loader-wrapper").style.display = "none";
    });

    // Calculate total cost
    let total = 0;
    let people = <?php echo (int)$people; ?>;

    function togglePrice(checkbox, price) {
        if (checkbox.checked) {
            total += price * people;
        } else {
            total -= price * people;
        }
        document.getElementById("totalPrice").innerText = "₹" + total.toLocaleString();
    }

    // Switch between AI and Manual modes
    function switchMode(newMode) {
        // Show loader during transition
        document.getElementById("loader-wrapper").style.display = "flex";
        document.querySelector(".loader-text").innerText = "Loading " + (newMode === 'ai' ? "AI" : "Manual") + " Plan...";
        
        // Get all current parameters
        const urlParams = new URLSearchParams();
        
        // Add all required parameters
        urlParams.set('mode', newMode);
        urlParams.set('location', '<?php echo urlencode($location); ?>');
        urlParams.set('date', '<?php echo urlencode($date); ?>');
        urlParams.set('days', '<?php echo urlencode($days); ?>');
        urlParams.set('people', '<?php echo urlencode($people); ?>');
        urlParams.set('budget', '<?php echo urlencode($budget); ?>');
        
        // Redirect to the new URL
        window.location.href = '?' + urlParams.toString();
    }

    // Generate PDF from AI Plan
    function generatePDF() {
        const element = document.getElementById("ai-plan-content");
        const opt = {
            margin: 10,
            filename: 'travel_plan_<?php echo $location; ?>.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        // Show loader
        document.getElementById("loader-wrapper").style.display = "flex";
        document.querySelector(".loader-text").innerText = "Generating PDF...";
        
        // Generate PDF
        html2pdf().set(opt).from(element).save().finally(() => {
            // Hide loader when done
            document.getElementById("loader-wrapper").style.display = "none";
        });
    }

    // Initialize any checkboxes that might be checked (if coming back from another page)
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.custom-checkbox');
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const price = parseInt(checkbox.getAttribute('data-price') || 0);
                togglePrice(checkbox, price);
            }
        });
    });
</script>
</body>
</html>