<?php
$host = 'localhost';
$username = 'lab5_user';
$password = 'password123';
$dbname = 'world';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get parameters from URL
$country = isset($_GET['country']) ? trim($_GET['country']) : '';
$lookup = isset($_GET['lookup']) ? trim($_GET['lookup']) : '';

if ($country === '') {
    echo "Please provide a country name in the URL, e.g., ?country=Jamaica";
    exit;
}

if ($lookup === 'cities') {
    // Query cities for the given country
    $stmt = $conn->prepare("
        SELECT ci.name AS city, ci.district, ci.population
        FROM cities ci
        JOIN countries co ON ci.country_code = co.code
        WHERE co.name LIKE :country
    ");
    $stmt->execute(['country' => "%$country%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($results) {
        echo "<table border='1'>
                <tr><th>City</th><th>District</th><th>Population</th></tr>";
        foreach ($results as $row) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['city']) . "</td>
                    <td>" . htmlspecialchars($row['district']) . "</td>
                    <td>" . number_format($row['population']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No cities found for '$country'.";
    }

} else {
    // Query countries
    $stmt = $conn->prepare("
        SELECT name, continent, head_of_state 
        FROM countries 
        WHERE name LIKE :country
    ");
    $stmt->execute(['country' => "%$country%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($results) {
        echo "<table border='1'>
                <tr><th>Country</th><th>Continent</th><th>Head of State</th></tr>";
        foreach ($results as $row) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['continent']) . "</td>
                    <td>" . htmlspecialchars($row['head_of_state']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No countries found matching '$country'.";
    }
}
?>
