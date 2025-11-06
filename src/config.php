<?php
// Простейшая версия для теста
class Database {
    public function getConnection() {
        try {
            $conn = new PDO(
                "mysql:host=mysql;dbname=crm_database", 
                "root", 
                "password"
            );
            
            // Пробуем установить атрибут
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $conn;
            
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }
}
?>

<?php
// class Database {
//     // Для XAMPP (без Docker)
//     private $host = 'localhost';
//     private $db_name = 'crm_database';
//     private $username = 'root';
//     private $password = '';           // Обычно пустой в XAMPP
//     private $port = '3306';
    
//     public $conn;

//     public function getConnection() {
//         $this->conn = null;
//         try {
//             $this->conn = new PDO(
//                 "mysql:host={$this->host};port={$this->port};dbname={$this->db_name}", 
//                 $this->username, 
//                 $this->password
//             );
//             $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
//         } catch(PDOException $exception) {
//             echo "Connection error: " . $exception->getMessage();
//         }
//         return $this->conn;
//     }
// }
?>