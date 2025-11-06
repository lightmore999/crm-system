<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$client_id = $_GET['id'] ?? null;

if (!$client_id) {
    header("Location: index.php");
    exit;
}

// Получаем данные клиента
$query = "SELECT * FROM clients WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$client_id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    header("Location: index.php");
    exit;
}

// Обработка удаления при POST запросе
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "DELETE FROM clients WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$client_id]);
    
    header("Location: index.php?deleted=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Удаление клиента - CRM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ Удаление клиента</h1>
            <a href="index.php" class="btn btn-secondary btn-md">← Назад к списку</a>
        </div>

        <div class="form-container">
            <div style="text-align: center; padding: 20px 0;">
                <div style="font-size: 4em; margin-bottom: 20px;">⚠️</div>
                <h2 style="color: #e74c3c; margin-bottom: 15px;">Подтверждение удаления</h2>
                <p style="font-size: 1.2em; color: #7f8c8d; margin-bottom: 10px;">
                    Вы действительно хотите удалить клиента:
                </p>
                <p style="font-size: 1.4em; font-weight: bold; color: #2c3e50; margin-bottom: 30px;">
                    "<?php echo htmlspecialchars($client['name']); ?>"
                </p>
                
                <form method="post" style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-danger btn-lg">🗑️ Да, удалить</button>
                    <a href="index.php" class="btn btn-light btn-lg">❌ Отмена</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>