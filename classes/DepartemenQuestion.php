<?php
/**
 * DepartemenQuestion Model
 * Handles CRUD operations for department questions and answers
 */

require_once 'BaseModel.php';

class DepartemenQuestion extends BaseModel {
    protected $table = 'departemen_questions';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'departemen_kode',
        'question_text',
        'question_order',
        'is_required'
    ];
    
    /**
     * Get questions by department code
     */
    public function getQuestionsByDepartment($departemenKode) {
        try {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE departemen_kode = ? 
                    ORDER BY question_order ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$departemenKode]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting questions by department: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Save answers for a pendaftar
     */
    public function saveAnswers($pendaftarUuid, $answers) {
        try {
            $this->db->beginTransaction();
            
            // Delete existing answers first
            $deleteStmt = $this->db->prepare("DELETE FROM pendaftar_answers WHERE pendaftar_uuid = ?");
            $deleteStmt->execute([$pendaftarUuid]);
            
            // Insert new answers
            $insertStmt = $this->db->prepare(
                "INSERT INTO pendaftar_answers (pendaftar_uuid, question_id, answer_text) 
                 VALUES (?, ?, ?)"
            );
            
            $consolidatedAnswers = [];
            foreach ($answers as $questionId => $answerText) {
                if (!empty(trim($answerText))) {
                    $insertStmt->execute([$pendaftarUuid, $questionId, trim($answerText)]);
                    $consolidatedAnswers[] = "Q{$questionId}: " . trim($answerText);
                }
            }
            
            // Also update the departemen_answers field in the main pendaftar table for backward compatibility
            if (!empty($consolidatedAnswers)) {
                $consolidatedText = implode("\n\n", $consolidatedAnswers);
                $updateStmt = $this->db->prepare("UPDATE pendaftar SET departemen_answers = ? WHERE uuid = ?");
                $updateStmt->execute([$consolidatedText, $pendaftarUuid]);
            }
            
            $this->db->commit();
            return true;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Error saving answers: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get answers for a pendaftar
     */
    public function getAnswersByPendaftar($pendaftarUuid) {
        try {
            $sql = "SELECT pa.*, dq.question_text, dq.question_order 
                    FROM pendaftar_answers pa
                    JOIN departemen_questions dq ON pa.question_id = dq.id
                    WHERE pa.pendaftar_uuid = ?
                    ORDER BY dq.question_order ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$pendaftarUuid]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting answers by pendaftar: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get complete pendaftar data with questions and answers
     */
    public function getPendaftarComplete($uuid) {
        try {
            $sql = "SELECT * FROM pendaftar_complete WHERE uuid = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$uuid]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting complete pendaftar data: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Log application activity
     */
    public function logActivity($pendaftarUuid, $action, $description = null, $ipAddress = null, $userAgent = null) {
        try {
            $sql = "INSERT INTO application_logs (pendaftar_uuid, action, description, ip_address, user_agent) 
                    VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $pendaftarUuid,
                $action,
                $description,
                $ipAddress ?: $_SERVER['REMOTE_ADDR'] ?? null,
                $userAgent ?: $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
        } catch (PDOException $e) {
            error_log("Error logging activity: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Validate answers
     */
    public function validateAnswers($departemenKode, $answers) {
        $errors = [];
        
        // Get required questions for the department
        $questions = $this->getQuestionsByDepartment($departemenKode);
        
        foreach ($questions as $question) {
            $questionKey = 'question_' . $question['id'];
            
            if ($question['is_required']) {
                if (!isset($answers[$questionKey]) || empty(trim($answers[$questionKey]))) {
                    $errors[$questionKey] = "Pertanyaan nomor " . $question['question_order'] . " wajib diisi";
                } elseif (strlen(trim($answers[$questionKey])) < 10) {
                    $errors[$questionKey] = "Jawaban pertanyaan nomor " . $question['question_order'] . " minimal 10 karakter";
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Get statistics for department
     */
    public function getDepartmentStats($departemenKode) {
        try {
            $sql = "SELECT 
                        COUNT(DISTINCT p.uuid) as total_pendaftar,
                        COUNT(DISTINCT CASE WHEN p.status = 'submitted' THEN p.uuid END) as submitted_count,
                        COUNT(DISTINCT CASE WHEN p.status = 'approved' THEN p.uuid END) as approved_count,
                        COUNT(DISTINCT CASE WHEN p.status = 'rejected' THEN p.uuid END) as rejected_count,
                        AVG(LENGTH(pa.answer_text)) as avg_answer_length
                    FROM pendaftar p
                    LEFT JOIN pendaftar_answers pa ON p.uuid = pa.pendaftar_uuid
                    WHERE p.departemen = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$departemenKode]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting department stats: " . $e->getMessage());
            return null;
        }
    }
}
