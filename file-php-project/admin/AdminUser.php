<?php

require_once '../Classes/Database.php'; 

class AdminUser {
    private $pdo;

    public function __construct() {
        $database = Database::getInstance();
        $this->pdo = $database->getConnection();
    }

 
   public function getAllUsers() {
    $stmt = $this->pdo->prepare("SELECT user_id, first_name, last_name, email, role, created_at FROM users WHERE deleted_at IS NULL ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function softDeleteUser($user_id) {
    // Only allow soft-deleting non-admins (double safety)
    $check = $this->pdo->prepare("SELECT role FROM users WHERE user_id = ? AND deleted_at IS NULL");
    $check->execute([$user_id]);
    $user = $check->fetch();
    
    if (!$user || $user['role'] === 'admin') {
        return false;
    }

    $stmt = $this->pdo->prepare("UPDATE users SET deleted_at = NOW() WHERE user_id = ?");
    return $stmt->execute([$user_id]);
}


    public function getUserById($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE user_id = ? AND deleted_at IS NULL");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

  
    public function updateUser($userId, $firstName, $lastName, $email, $location, $role) {
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, location = ?, role = ? WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$firstName, $lastName, $email, $location, $role, $userId]);
        return $stmt->rowCount() > 0; 
    }

   
    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->rowCount() > 0; 
    }

   
}

?>