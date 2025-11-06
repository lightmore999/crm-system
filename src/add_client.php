<?php
require_once 'config.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];
    
    $query = "INSERT INTO clients (name, email, phone, status) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$name, $email, $phone, $status])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Добавить клиента - CRM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Добавить нового клиента</h1>
            <a href="index.php" class="btn btn-secondary btn-md">← Назад к списку</a>
        </div>

        <div class="form-container">
            <form method="post">
                <div class="form-group">
                    <label>📛 Имя клиента:</label>
                    <input type="text" name="name" class="form-input" placeholder="Введите имя клиента" required>
                </div>
                
                <div class="form-group">
                    <label>📧 Email:</label>
                    <input type="email" name="email" class="form-input" placeholder="email@example.com">
                </div>
                
                <div class="form-group">
                    <label>📞 Телефон:</label>
                    <input type="text" name="phone" class="form-input" placeholder="+7 (XXX) XXX-XX-XX">
                </div>
                
                <div class="form-group">
                    <label>🎯 Статус:</label>
                    <select name="status" class="form-select">
                        <option value="new">🆕 Новый</option>
                        <option value="active">✅ Активный</option>
                        <option value="inactive">❌ Неактивный</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">💾 Сохранить клиента</button>
                    <a href="index.php" class="btn btn-light btn-lg">❌ Отмена</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>