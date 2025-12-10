<?php
$host = "sql304.infinityfree.com";
$dbUser = "if0_40159031";
$dbName = "if0_40159031_interstock_manager";
$dbPass = "hF1omMexoC";


$dns = "mysql:host=$host;dbname=$dbName;charset=utf8mb4";
$pdo = new PDO($dns, $dbUser, $dbPass);

$options = [ 
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $conexao = new PDO($dns, $dbUser, $dbPass, $options);
    #echo "sucess <br>";
} catch (\PDOException $e) {
print("Conection Failed" . $e->getMessage());
}



?>
