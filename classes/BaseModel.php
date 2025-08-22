<?php
/**
 * Base Model Class
 * Provides basic CRUD operations for all models
 */

require_once 'Database.php';

abstract class BaseModel {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $hidden = [];
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Find record by ID
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result ? $this->hideFields($result) : null;
    }
    
    /**
     * Find all records
     */
    public function findAll($conditions = [], $orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . $this->buildWhereClause($conditions);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->prepare($sql);
        $this->bindParams($stmt, $conditions);
        $stmt->execute();
        
        $results = $stmt->fetchAll();
        return array_map([$this, 'hideFields'], $results);
    }
    
    /**
     * Create new record
     */
    public function create($data) {
        $data = $this->filterFillable($data);
        $data = $this->beforeSave($data);
        
        $fields = array_keys($data);
        $placeholders = ':' . implode(', :', $fields);
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES ({$placeholders})";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        if ($stmt->execute()) {
            $id = $this->db->lastInsertId();
            return $this->find($id ?: $data[$this->primaryKey]);
        }
        
        return false;
    }
    
    /**
     * Update record
     */
    public function update($id, $data) {
        $data = $this->filterFillable($data);
        $data = $this->beforeSave($data);
        
        $setPairs = [];
        foreach (array_keys($data) as $field) {
            $setPairs[] = "{$field} = :{$field}";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $setPairs) . " WHERE {$this->primaryKey} = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        if ($stmt->execute()) {
            return $this->find($id);
        }
        
        return false;
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Count records
     */
    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . $this->buildWhereClause($conditions);
        }
        
        $stmt = $this->db->prepare($sql);
        $this->bindParams($stmt, $conditions);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Execute custom query
     */
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->db->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->db->rollback();
    }
    
    /**
     * Filter fillable fields
     */
    protected function filterFillable($data) {
        if (empty($this->fillable)) {
            return $data;
        }
        
        return array_intersect_key($data, array_flip($this->fillable));
    }
    
    /**
     * Hide sensitive fields
     */
    protected function hideFields($data) {
        if (empty($this->hidden)) {
            return $data;
        }
        
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }
        
        return $data;
    }
    
    /**
     * Build WHERE clause
     */
    protected function buildWhereClause($conditions) {
        $clauses = [];
        
        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                $placeholders = ':' . $field . '_' . implode(', :' . $field . '_', array_keys($value));
                $clauses[] = "{$field} IN ({$placeholders})";
            } else {
                $clauses[] = "{$field} = :{$field}";
            }
        }
        
        return implode(' AND ', $clauses);
    }
    
    /**
     * Bind parameters
     */
    protected function bindParams($stmt, $conditions) {
        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                foreach ($value as $index => $val) {
                    $stmt->bindValue(':' . $field . '_' . $index, $val);
                }
            } else {
                $stmt->bindValue(':' . $field, $value);
            }
        }
    }
    
    /**
     * Hook: Before save
     */
    protected function beforeSave($data) {
        return $data;
    }
    
    /**
     * Validate data
     */
    public function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            
            if (strpos($rule, 'required') !== false && empty($value)) {
                $errors[$field] = "Field {$field} is required";
                continue;
            }
            
            if (strpos($rule, 'email') !== false && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "Field {$field} must be a valid email";
            }
            
            if (preg_match('/max:(\d+)/', $rule, $matches)) {
                $maxLength = $matches[1];
                if (strlen($value) > $maxLength) {
                    $errors[$field] = "Field {$field} must not exceed {$maxLength} characters";
                }
            }
            
            if (preg_match('/min:(\d+)/', $rule, $matches)) {
                $minLength = $matches[1];
                if (strlen($value) < $minLength) {
                    $errors[$field] = "Field {$field} must be at least {$minLength} characters";
                }
            }
        }
        
        return $errors;
    }
}
?>
