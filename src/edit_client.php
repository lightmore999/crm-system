<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Получаем данные клиента для редактирования
$client_id = $_GET['id'] ?? null;
$client = null;

if ($client_id) {
    $query = "SELECT * FROM clients WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$client_id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Обработка формы обновления
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];
    
    $query = "UPDATE clients SET name = ?, email = ?, phone = ?, status = ? WHERE id = ?";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$name, $email, $phone, $status, $client_id])) {
        header("Location: index.php");
        exit;
    }
}

if (!$client) {
    die("Клиент не найден");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Редактировать клиента - CRM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Редактировать клиента</h1>
            <a href="index.php" class="btn btn-secondary btn-md">← Назад к списку</a>
        </div>

        <div class="form-container">
            <form method="post">
                <div class="form-group">
                    <label>📛 Имя клиента:</label>
                    <input type="text" name="name" class="form-input" 
                           value="<?php echo htmlspecialchars($client['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>📧 Email:</label>
                    <input type="email" name="email" class="form-input" 
                           value="<?php echo htmlspecialchars($client['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label>📞 Телефон:</label>
                    <input type="text" name="phone" class="form-input" 
                           value="<?php echo htmlspecialchars($client['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label>🎯 Статус:</label>
                    <select name="status" class="form-select">
                        <option value="new" <?php echo $client['status'] == 'new' ? 'selected' : ''; ?>>🆕 Новый</option>
                        <option value="active" <?php echo $client['status'] == 'active' ? 'selected' : ''; ?>>✅ Активный</option>
                        <option value="inactive" <?php echo $client['status'] == 'inactive' ? 'selected' : ''; ?>>❌ Неактивный</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">💾 Сохранить изменения</button>
                    <a href="index.php" class="btn btn-light btn-lg">❌ Отмена</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>