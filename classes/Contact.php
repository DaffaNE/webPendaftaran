
<?php
/**
 * Contact Class
 * Handles contact form submissions and CRUD operations
 */

require_once 'Database.php';

class Contact {
    private $db;
    private $table = 'contacts';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new contact submission
     */
    public function create($data) {
        // Validate required fields
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        // Generate UUID
        $uuid = $this->generateUUID();
        
        $sql = "INSERT INTO {$this->table} (uuid, name, email, whatsapp, message, is_read, created_at, updated_at) 
                VALUES (:uuid, :name, :email, :whatsapp, :message, 0, NOW(), NOW())";
        
        $stmt = $this->db->prepare($sql);
        
        try {
            $result = $stmt->execute([
                ':uuid' => $uuid,
                ':name' => trim($data['name']),
                ':email' => trim($data['email']),
                ':whatsapp' => trim($data['whatsapp']),
                ':message' => trim($data['message'])
            ]);
            
            if ($result) {
                return ['success' => true, 'uuid' => $uuid, 'message' => 'Pesan berhasil dikirim'];
            } else {
                throw new Exception('Gagal menyimpan pesan');
            }
        } catch (PDOException $e) {
            throw new Exception('Database error: ' . $e->getMessage());
        }
    }
    
    /**
     * Get all contacts with pagination
     */
    public function getAll($page = 1, $limit = 10, $search = '') {
        $offset = ($page - 1) * $limit;
        $whereClause = '';
        $params = [];
        if (!empty($search)) {
            $whereClause = "WHERE name LIKE ? OR email LIKE ? OR message LIKE ?";
            $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
        }
        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}";
        $countStmt = $this->db->prepare($countSql);
        if (!empty($params)) {
            $countStmt->execute($params);
        } else {
            $countStmt->execute();
        }
        $totalRecords = $countStmt->fetch()['total'];
        // Get records (inject limit/offset as integers)
        $sql = "SELECT * FROM {$this->table} {$whereClause} ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->execute($params);
        } else {
            $stmt->execute();
        }
        $contacts = $stmt->fetchAll();
        return [
            'data' => $contacts,
            'total' => $totalRecords,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => ceil($totalRecords / $limit)
        ];
    }
    
    /**
     * Get contact by UUID
     */
    public function findByUuid($uuid) {
        $sql = "SELECT * FROM {$this->table} WHERE uuid = :uuid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uuid' => $uuid]);
        
        return $stmt->fetch();
    }
    
    /**
     * Mark contact as read
     */
    public function markAsRead($uuid) {
        $sql = "UPDATE {$this->table} SET is_read = 1, updated_at = NOW() WHERE uuid = :uuid";
        $stmt = $this->db->prepare($sql);
        
        try {
            $result = $stmt->execute([':uuid' => $uuid]);
            if ($result) {
                return ['success' => true, 'message' => 'Status berhasil diupdate'];
            } else {
                throw new Exception('Gagal mengupdate status');
            }
        } catch (PDOException $e) {
            throw new Exception('Database error: ' . $e->getMessage());
        }
    }
    
    /**
     * Mark contact as unread
     */
    public function markAsUnread($uuid) {
        $sql = "UPDATE {$this->table} SET is_read = 0, updated_at = NOW() WHERE uuid = :uuid";
        $stmt = $this->db->prepare($sql);
        
        try {
            $result = $stmt->execute([':uuid' => $uuid]);
            if ($result) {
                return ['success' => true, 'message' => 'Status berhasil diupdate'];
            } else {
                throw new Exception('Gagal mengupdate status');
            }
        } catch (PDOException $e) {
            throw new Exception('Database error: ' . $e->getMessage());
        }
    }
    
    /**
     * Delete contact
     */
    public function delete($uuid) {
        $sql = "DELETE FROM {$this->table} WHERE uuid = :uuid";
        $stmt = $this->db->prepare($sql);
        
        try {
            $result = $stmt->execute([':uuid' => $uuid]);
            if ($result) {
                return ['success' => true, 'message' => 'Pesan berhasil dihapus'];
            } else {
                throw new Exception('Gagal menghapus pesan');
            }
        } catch (PDOException $e) {
            throw new Exception('Database error: ' . $e->getMessage());
        }
    }
    
    /**
     * Get unread count
     */
    public function getUnreadCount() {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch()['count'];
    }
    
    /**
     * Validate contact data
     */
    private function validate($data) {
        $errors = [];
        
        // Name validation
        if (empty($data['name'])) {
            $errors[] = 'Nama harus diisi';
        } elseif (strlen(trim($data['name'])) < 3) {
            $errors[] = 'Nama minimal 3 karakter';
        } elseif (strlen(trim($data['name'])) > 100) {
            $errors[] = 'Nama maksimal 100 karakter';
        }
        
        // Email validation
        if (empty($data['email'])) {
            $errors[] = 'Email harus diisi';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid';
        } elseif (strlen($data['email']) > 100) {
            $errors[] = 'Email maksimal 100 karakter';
        }
        
        // WhatsApp validation
        if (empty($data['whatsapp'])) {
            $errors[] = 'Nomor WhatsApp harus diisi';
        } else {
            $whatsapp = preg_replace('/[^0-9]/', '', $data['whatsapp']);
            if (strlen($whatsapp) < 10) {
                $errors[] = 'Nomor WhatsApp minimal 10 digit';
            } elseif (strlen($whatsapp) > 15) {
                $errors[] = 'Nomor WhatsApp maksimal 15 digit';
            }
        }
        
        // Message validation
        if (empty($data['message'])) {
            $errors[] = 'Pesan harus diisi';
        } elseif (strlen(trim($data['message'])) < 10) {
            $errors[] = 'Pesan minimal 10 karakter';
        } elseif (strlen(trim($data['message'])) > 1000) {
            $errors[] = 'Pesan maksimal 1000 karakter';
        }
        
        return $errors;
    }
    
    /**
     * Generate UUID v4
     */
    private function generateUUID() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
    
    /**
     * Check if email already exists within last 24 hours
     */
    public function checkRecentSubmission($email) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE email = :email AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch()['count'] > 0;
    }
}
?>
