<?php

try {

$conn = new PDO(
"mysql:host=127.0.0.1;port=3307;dbname=shop_db",
"root",
"",
array(PDO::ATTR_TIMEOUT => 5)
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "DB Connected <br>";

} catch(PDOException $e) {

die("Connection Failed: " . $e->getMessage());

}

?>