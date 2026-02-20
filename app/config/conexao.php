<?php
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;port=3307;dbname=crud_mvc',
        'root',
        '1@gustavo'
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
