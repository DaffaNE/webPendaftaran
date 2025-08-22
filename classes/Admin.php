<?php
/**
 * Admin Model
 * Handles authentication and admin operations
 */

require_once 'BaseModel.php';

class Admin extends BaseModel {
    protected $table = 'admin';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'username',
        'password',
        'email',
        'nama_lengkap',
        'role'
    ];
    
    protected $hidden = ['password'];
    
    /**
     * Authenticate admin
     */
    public function authenticate($username, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $this->hideFields($admin);
        }
        
        return false;
    }
    
    /**
     * Create admin with hashed password
     */
    public function create($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return parent::create($data);
    }
    
    /**
     * Update admin password
     */
    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $hashedPassword]);
    }
    
    /**
     * Check if username exists
     */
    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE username = :username";
        $params = [':username' => $username];
        
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Validate admin data
     */
    public function validateAdmin($data) {
        $rules = [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email|max:255',
            'nama_lengkap' => 'required|max:255',
            'password' => 'required|min:6'
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Check if username already exists
        if (isset($data['username']) && $this->usernameExists($data['username'])) {
            $errors['username'] = 'Username sudah digunakan';
        }
        
        return $errors;
    }
}
?>
