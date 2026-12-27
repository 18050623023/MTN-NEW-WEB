<?php
// database-check.php
$host = 'localhost';
$dbname = 'u484467957_newmtn';
$username = 'u484467957_newmtn';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>Database Check: Categories</h2>";
    
    $stmt = $pdo->query("SELECT id, name, slug, description, icon, type, ordered, is_published FROM categories ORDER BY ordered");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($categories);
    echo "</pre>";

    echo "<h2>Check piwulang-guru category:</h2>";
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = :slug");
    $stmt->execute(['slug' => 'piwulang-guru']);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    } else {
        echo "<p>Category 'piwulang-guru' NOT FOUND!</p>";
    }

    echo "<h2>Check piwulangs table:</h2>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'piwulangs'");
    if ($stmt->rowCount() > 0) {
        echo "<p>Table piwulangs EXISTS</p>";
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM piwulangs WHERE is_published = 1");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Published piwulangs: {$count['count']}</p>";
    } else {
        echo "<p>Table piwulangs NOT FOUND!</p>";
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
