<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cart_items = json_decode($_POST['cart_items'], true);

    $host = "localhost";
    $dbname = "saat_magazasi";
    $user = "postgres";
    $password = "password";

    try {
        $db = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        foreach ($cart_items as $item) {
            $query = "INSERT INTO cart (product, price) VALUES (:product, :price)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':product', $item['product']);
            $stmt->bindParam(':price', $item['price']);
            $stmt->execute();
        }
        echo "Sepet başarıyla kaydedildi!";
    } catch (PDOException $e) {
        echo "Hata: " . $e->getMessage();
    }
}
?>