<?php
/**
 * Event Model
 * Handles CRUD operations for events table
 */

require_once 'BaseModel.php';

class Event extends BaseModel {
    protected $table = 'events';
    protected $primaryKey = 'id';

    protected $fillable = [
        'uuid',
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'status',
        'image_path'
    ];

    protected $hidden = [];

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
     * Create new event with UUID
     */
    public function create($data) {
        if (empty($data['uuid'])) {
            $data['uuid'] = $this->generateUUID();
        }
        return parent::create($data);
    }

    /**
     * Basic validation for events
     */
    public function validateEvent($data) {
        $errors = [];

        if (empty($data['title']) || strlen(trim($data['title'])) < 3) {
            $errors['title'] = 'Judul event minimal 3 karakter';
        }

        if (empty($data['start_date'])) {
            $errors['start_date'] = 'Tanggal mulai harus diisi';
        }

        if (!empty($data['end_date']) && !empty($data['start_date'])) {
            $start = strtotime($data['start_date']);
            $end = strtotime($data['end_date']);
            if ($end !== false && $start !== false && $end < $start) {
                $errors['end_date'] = 'Tanggal selesai tidak boleh sebelum tanggal mulai';
            }
        }

        if (!empty($data['status']) && !in_array($data['status'], ['draft', 'published', 'archived'])) {
            $errors['status'] = 'Status event tidak valid';
        }

        return $errors;
    }

    /**
     * Before save hook - normalize and trim data
     */
    protected function beforeSave($data) {
        $fieldsToTrim = ['title', 'description', 'location'];
        foreach ($fieldsToTrim as $f) {
            if (isset($data[$f])) {
                $data[$f] = trim($data[$f]);
            }
        }
        return $data;
    }

    /**
     * Get all events with pagination and optional search
     */
    public function getAll($page = 1, $limit = 10, $search = '', $status = '') {
        $offset = ($page - 1) * $limit;
        $where = '';
        $params = [];

        if ($search !== '') {
            $where = "WHERE title LIKE :q OR location LIKE :q OR status LIKE :q";
            $params[':q'] = "%{$search}%";
        }

        if ($status !== '') {
            if ($where !== '') {
                $where .= " AND status = :status";
            } else {
                $where = "WHERE status = :status";
            }
            $params[':status'] = $status;
        }

        // Count total
        $countSql = "SELECT COUNT(*) AS total FROM {$this->table} {$where}";
        $stmt = $this->db->prepare($countSql);
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        $total = (int)($stmt->fetch()['total'] ?? 0);

        // Fetch data
        $sql = "SELECT * FROM {$this->table} {$where} ORDER BY start_date DESC, id DESC LIMIT {$limit} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        $rows = $stmt->fetchAll();

        return [
            'data' => $rows,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => $limit > 0 ? (int)ceil($total / $limit) : 1,
        ];
    }

    /**
     * Find by UUID
     */
    public function findByUuid($uuid) {
        $sql = "SELECT * FROM {$this->table} WHERE uuid = :uuid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uuid', $uuid);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Update by UUID
     */
    public function updateByUuid($uuid, $data) {
        // Translate uuid to id
        $row = $this->findByUuid($uuid);
        if (!$row) return false;
        return $this->update($row[$this->primaryKey], $data);
    }

    /**
     * Delete by UUID
     */
    public function deleteByUuid($uuid) {
        $row = $this->findByUuid($uuid);
        if (!$row) return false;
        return $this->delete($row[$this->primaryKey]);
    }
}
?>
