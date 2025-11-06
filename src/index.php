<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Обработка изменения статуса
if (isset($_GET['change_status'])) {
    $client_id = $_GET['id'];
    $new_status = $_GET['status'];
    
    $query = "UPDATE clients SET status = ? WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$new_status, $client_id]);
    
    header("Location: index.php");
    exit;
}

// Получаем список клиентов
$query = "SELECT * FROM clients ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRM System</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 CRM System - Клиенты</h1>
            <a href="add_client.php" class="btn btn-primary btn-lg">+ Добавить клиента</a>
        </div>

        <div class="search-filter-panel">
            <div class="search-box">
                <input type="text" id="searchInput" class="search-input" 
                    placeholder="🔍 Поиск по имени, email или телефону...">
                <button onclick="clearSearch()" class="btn btn-light btn-sm clear-btn" title="Очистить поиск">
                    ×
                </button>
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn active" data-status="all">Все</button>
                <button class="filter-btn" data-status="new">Новые</button>
                <button class="filter-btn" data-status="active">Активные</button>
                <button class="filter-btn" data-status="inactive">Неактивные</button>
            </div>
            
            <div class="stats">
                <span id="clientsCount"><?php echo count($clients); ?></span> клиентов
            </div>
        </div>

        <div class="clients-grid" id="clientsGrid">
            <?php if (count($clients) > 0): ?>
                <?php foreach ($clients as $client): ?>
                    <div class="client-card <?php echo $client['status']; ?>" 
                        data-client-id="<?php echo $client['id']; ?>"
                        data-name="<?php echo htmlspecialchars(mb_strtolower(trim($client['name']), 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?>"
                        data-email="<?php echo htmlspecialchars(mb_strtolower(trim($client['email']), 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?>" 
                        data-phone="<?php echo htmlspecialchars($client['phone']); ?>"
                        data-status="<?php echo $client['status']; ?>">
                        
                        <div class="client-name"><?php echo htmlspecialchars($client['name']); ?></div>
                        
                        <div class="client-info">
                            📧 <?php echo htmlspecialchars($client['email']); ?>
                        </div>
                        
                        <div class="client-info">
                            📞 <?php echo htmlspecialchars($client['phone']); ?>
                        </div>
                        
                        <div class="client-info">
                            <span class="status-badge status-<?php echo $client['status']; ?>">
                                <?php echo $client['status']; ?>
                            </span>
                        </div>
                        
                        <small class="client-date">Добавлен: <?php echo $client['created_at']; ?></small>
                        
                        <div class="actions">
                            <a href="edit_client.php?id=<?php echo $client['id']; ?>" class="btn btn-secondary btn-sm">
                                ✏️ Редактировать
                            </a>
                            
                            <a href="delete_client.php?id=<?php echo $client['id']; ?>" 
                               class="btn btn-secondary btn-sm" >
                                🗑️ Удалить
                            </a>
                            
                            <form class="status-form" method="get" action="index.php">
                                <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="new" <?php echo $client['status'] == 'new' ? 'selected' : ''; ?>>Новый</option>
                                    <option value="active" <?php echo $client['status'] == 'active' ? 'selected' : ''; ?>>Активный</option>
                                    <option value="inactive" <?php echo $client['status'] == 'inactive' ? 'selected' : ''; ?>>Неактивный</option>
                                </select>
                                <input type="hidden" name="change_status" value="1">
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h2>📭 Клиентов пока нет</h2>
                    <p>Добавьте первого клиента чтобы начать работу</p>
                    <a href="add_client.php" class="btn btn-primary btn-lg">+ Добавить клиента</a>
                </div>
            <?php endif; ?>
        </div>

        <div id="noResults" class="empty-state" style="display: none;">
            <h2>🔍 Клиенты не найдены</h2>
            <p>Попробуйте изменить поисковый запрос или фильтр</p>
            <button onclick="clearSearchAndFilters()" class="btn btn-secondary">Сбросить фильтры</button>
        </div>
        
        <div id="noResults" class="empty-state" style="display: none;">
            <h2>🔍 Клиенты не найдены</h2>
            <p>Попробуйте изменить поисковый запрос или фильтр</p>
            <button onclick="clearSearchAndFilters()" class="btn edit-btn">Сбросить фильтры</button>
        </div>
    </div>

    <script src="js/search.js"></script>
</body>
</