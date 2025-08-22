<?php
/**
 * Pendaftar Model
 * Handles CRUD operations for pendaftar table
 */

require_once 'BaseModel.php';

class Pendaftar extends BaseModel {
    protected $table = 'pendaftar';
    protected $primaryKey = 'uuid';
    
    protected $fillable = [
        'uuid',
        'namaPendaftar',
        'email',
        'jabatan',
        'motivasi',
        'noWhatsapp',
        'usia',
        'domisili',
        'departemen',
        'event_uuid',
        'departemen_answers',
        'status'
    ];
    
    protected $hidden = [];
    
    /**
     * Generate UUID for new pendaftar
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
     * Create new pendaftar with UUID
     */
    public function create($data) {
        $data['uuid'] = $this->generateUUID();
        return parent::create($data);
    }
    
    /**
     * Before save hook - add validation and data processing
     */
    protected function beforeSave($data) {
        // Clean phone number
        if (isset($data['noWhatsapp'])) {
            $data['noWhatsapp'] = preg_replace('/[^0-9]/', '', $data['noWhatsapp']);
            
            // Add country code if not present
            if (!str_starts_with($data['noWhatsapp'], '62')) {
                if (str_starts_with($data['noWhatsapp'], '0')) {
                    $data['noWhatsapp'] = '62' . substr($data['noWhatsapp'], 1);
                } else {
                    $data['noWhatsapp'] = '62' . $data['noWhatsapp'];
                }
            }
        }
        
        // Capitalize name
        if (isset($data['namaPendaftar'])) {
            $data['namaPendaftar'] = ucwords(strtolower($data['namaPendaftar']));
        }
        
        // Capitalize domisili
        if (isset($data['domisili'])) {
            $data['domisili'] = ucwords(strtolower($data['domisili']));
        }
        
        return $data;
    }
    
    /**
     * Validate pendaftar data
     */
    public function validatePendaftar($data) {
        $rules = [
            'namaPendaftar' => 'required|min:3|max:255',
            'email' => 'required|email|max:255',
            'noWhatsapp' => 'required|min:10|max:15',
            'usia' => 'required',
            'domisili' => 'required|max:255',
            'departemen' => 'required'
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Additional validations
        if (isset($data['usia']) && ($data['usia'] < 16 || $data['usia'] > 70)) {
            $errors['usia'] = 'Usia harus antara 16-70 tahun';
        }
        
        if (isset($data['departemen']) && !in_array($data['departemen'], ['sosial', 'pendidikan', 'medinfo', 'topman'])) {
            $errors['departemen'] = 'Departemen tidak valid';
        }
        
        // Check if email already exists
        if (isset($data['email']) && $this->emailExists($data['email'])) {
            $errors['email'] = 'Email sudah terdaftar';
        }
        
        return $errors;
    }
    
    /**
     * Check if email already exists
     */
    public function emailExists($email, $excludeUuid = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";
        $params = [':email' => $email];
        
        if ($excludeUuid) {
            $sql .= " AND uuid != :uuid";
            $params[':uuid'] = $excludeUuid;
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
     * Get pendaftar by departemen
     */
    public function getByDepartemen($departemen) {
        return $this->findAll(['departemen' => $departemen], 'tanggal_daftar DESC');
    }
    
    /**
     * Get pendaftar by status
     */
    public function getByStatus($status) {
        return $this->findAll(['status' => $status], 'tanggal_daftar DESC');
    }
    
    /**
     * Update status
     */
    public function updateStatus($uuid, $status) {
        if (!in_array($status, ['pending', 'approved', 'rejected'])) {
            return false;
        }
        
        return $this->update($uuid, ['status' => $status]);
    }
    
    /**
     * Get statistics
     */
    public function getStatistics() {
        $stats = [];
        
        // Total pendaftar
        $stats['total'] = $this->count();
        
        // By status
        $stats['pending'] = $this->count(['status' => 'pending']);
        $stats['approved'] = $this->count(['status' => 'approved']);
        $stats['rejected'] = $this->count(['status' => 'rejected']);
        
        // By departemen
        $departments = ['sosial', 'pendidikan', 'medinfo', 'topman'];
        foreach ($departments as $dept) {
            $stats['departemen'][$dept] = $this->count(['departemen' => $dept]);
        }
        
        // Recent registrations (last 7 days)
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE tanggal_daftar >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        $stats['recent'] = $result['count'];
        
        return $stats;
    }
    
    /**
     * Get complete pendaftar data with department info and answers
     */
    public function findWithAnswers($uuid) {
        $sql = "SELECT
                    p.*,
                    d.nama as departemen_nama,
                    d.deskripsi as departemen_deskripsi,
                    e.title as event_title,
                    e.description as event_description,
                    e.location as event_location,
                    e.start_date as event_start_date,
                    e.end_date as event_end_date,
                    e.image_path as event_image_path
                FROM {$this->table} p
                LEFT JOIN departemen d ON p.departemen = d.kode
                LEFT JOIN events e ON p.event_uuid = e.uuid
                WHERE p.uuid = :uuid";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':uuid', $uuid);
        $stmt->execute();
        $pendaftar = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$pendaftar) {
            return null;
        }
        
        // Get questions and answers
        $sql = "SELECT 
                    dq.id,
                    dq.question_text,
                    dq.question_order,
                    pa.answer_text,
                    pa.created_at as answer_date
                FROM departemen_questions dq
                LEFT JOIN pendaftar_answers pa ON dq.id = pa.question_id AND pa.pendaftar_uuid = :uuid
                WHERE dq.departemen_kode = :departemen
                ORDER BY dq.question_order";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':uuid', $uuid);
        $stmt->bindParam(':departemen', $pendaftar['departemen']);
        $stmt->execute();
        $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $pendaftar['questions_answers'] = $questions;
        
        return $pendaftar;
    }

    /**
     * Search pendaftar
     */
    public function search($keyword, $filters = []) {
        $sql = "SELECT * FROM {$this->table} WHERE 
                (namaPendaftar LIKE :keyword OR 
                 email LIKE :keyword OR 
                 domisili LIKE :keyword OR 
                 noWhatsapp LIKE :keyword)";
        
        $params = [':keyword' => "%{$keyword}%"];
        
        if (!empty($filters['departemen'])) {
            $sql .= " AND departemen = :departemen";
            $params[':departemen'] = $filters['departemen'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }
        
        $sql .= " ORDER BY tanggal_daftar DESC";
        
        return $this->query($sql, $params);
    }
}
?>
