<?php
// Debug کلاس Category - test.php
require_once 'config/config.php';

$category = new Category($db);

echo "<h3>Test Category Class:</h3>";

// تست 1: getAll(false) - فقط فعال‌ها
$categories_active = $category->getAll(false);
echo "<h4>getAll(false) - فقط فعال‌ها:</h4>";
echo "<pre>";
var_dump($categories_active);
echo "</pre>";

// تست 2: getAll(true) - همه
$categories_all = $category->getAll(true);  
echo "<h4>getAll(true) - همه:</h4>";
echo "<pre>";
var_dump($categories_all);
echo "</pre>";

// تست 3: کوئری مستقیم
echo "<h4>کوئری مستقیم:</h4>";
try {
    $query = "SELECT c.*, p.name as parent_name 
             FROM categories c 
             LEFT JOIN categories p ON c.parent_id = p.id 
             WHERE c.is_active = 1 
             ORDER BY c.parent_id, c.name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $direct_result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    var_dump($direct_result);
    echo "</pre>";
} catch (Exception $e) {
    echo "خطا: " . $e->getMessage();
}
?>