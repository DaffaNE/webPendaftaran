<?php
/**
 * API Endpoints for Pendaftar CRUD Operations
 */

require_once '../config/config.php';
require_once '../classes/Pendaftar.php';
require_once '../classes/Response.php';
require_once '../classes/Input.php';

// Set CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if (Input::get('REQUEST_METHOD') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$pendaftar = new Pendaftar();
$action = Input::get('action');

try {
    switch ($action) {
        case 'create':
            handleCreate($pendaftar);
            break;
            
        case 'read':
            handleRead($pendaftar);
            break;
            
        case 'update':
            handleUpdate($pendaftar);
            break;
            
        case 'delete':
            handleDelete($pendaftar);
            break;
            
        case 'list':
            handleList($pendaftar);
            break;
            
        case 'search':
            handleSearch($pendaftar);
            break;
            
        case 'statistics':
            handleStatistics($pendaftar);
            break;
            
        case 'update_status':
            handleUpdateStatus($pendaftar);
            break;
            
        default:
            Response::error('Invalid action', null, 400);
    }
} catch (Exception $e) {
    Response::serverError('An error occurred: ' . $e->getMessage());
}

/**
 * Handle create pendaftar
 */
function handleCreate($pendaftar) {
    if (!Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    $data = Input::json() ?: Input::post();
    
    // Validate input
    $errors = $pendaftar->validatePendaftar($data);
    if (!empty($errors)) {
        Response::validationError($errors);
    }
    
    // Create pendaftar
    $result = $pendaftar->create($data);
    
    if ($result) {
        Response::success('Pendaftar berhasil didaftarkan', $result, 201);
    } else {
        Response::error('Gagal mendaftarkan pendaftar');
    }
}

/**
 * Handle read single pendaftar
 */
function handleRead($pendaftar) {
    $uuid = Input::get('uuid');
    
    if (!$uuid) {
        Response::error('UUID is required');
    }
    
    $result = $pendaftar->find($uuid);
    
    if ($result) {
        Response::success('Pendaftar found', $result);
    } else {
        Response::notFound('Pendaftar not found');
    }
}

/**
 * Handle update pendaftar
 */
function handleUpdate($pendaftar) {
    if (!Input::isPut() && !Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    $uuid = Input::get('uuid');
    if (!$uuid) {
        Response::error('UUID is required');
    }
    
    $data = Input::json() ?: Input::post();
    
    // Check if pendaftar exists
    $existing = $pendaftar->find($uuid);
    if (!$existing) {
        Response::notFound('Pendaftar not found');
    }
    
    // Validate input
    $errors = $pendaftar->validatePendaftar($data);
    if (!empty($errors)) {
        Response::validationError($errors);
    }
    
    // Update pendaftar
    $result = $pendaftar->update($uuid, $data);
    
    if ($result) {
        Response::success('Pendaftar berhasil diupdate', $result);
    } else {
        Response::error('Gagal mengupdate pendaftar');
    }
}

/**
 * Handle delete pendaftar
 */
function handleDelete($pendaftar) {
    if (!Input::isDelete() && !Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    $uuid = Input::get('uuid');
    if (!$uuid) {
        Response::error('UUID is required');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $deleteAnswers = $data['deleteAnswers'] ?? false;
    
    try {
        // Get database connection from Pendaftar instance
        $db = $pendaftar->getConnection();
        
        // Start transaction
        $db->beginTransaction();
        
        // Delete answers if requested
        if ($deleteAnswers) {
            $stmt = $db->prepare("DELETE FROM pendaftar_answers WHERE pendaftar_uuid = ?");
            $stmt->execute([$uuid]);
        }
        
        // Delete the pendaftar record
        $stmt = $db->prepare("DELETE FROM pendaftar WHERE uuid = ?");
        $stmt->execute([$uuid]);
        
        // Commit transaction
        $db->commit();
        
        Response::success('Data deleted successfully');
    } catch (Exception $e) {
        // Rollback on error
        $db->rollBack();
        Response::serverError('Failed to delete data: ' . $e->getMessage());
    }
}

/**
 * Handle list all pendaftar
 */
function handleList($pendaftar) {
    $page = (int) Input::get('page', 1);
    $limit = (int) Input::get('limit', 10);
    $departemen = Input::get('departemen');
    $status = Input::get('status');
    $orderBy = Input::get('order_by', 'tanggal_daftar DESC');
    
    $offset = ($page - 1) * $limit;
    
    // Build conditions
    $conditions = [];
    if ($departemen) {
        $conditions['departemen'] = $departemen;
    }
    if ($status) {
        $conditions['status'] = $status;
    }
    
    // Get total count
    $total = $pendaftar->count($conditions);
    
    // Get data with pagination
    $data = $pendaftar->findAll($conditions, $orderBy, "$offset, $limit");
    
    Response::success('Data retrieved successfully', [
        'data' => $data,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_records' => $total,
            'limit' => $limit
        ]
    ]);
}

/**
 * Handle search pendaftar
 */
function handleSearch($pendaftar) {
    $keyword = Input::get('keyword');
    if (!$keyword) {
        // If no keyword provided, return list instead
        handleList($pendaftar);
        return;
    }
    
    $filters = [
        'departemen' => Input::get('departemen'),
        'status' => Input::get('status')
    ];
    
    $results = $pendaftar->search($keyword, $filters);
    
    Response::success('Search completed', $results);
}

/**
 * Handle get statistics
 */
function handleStatistics($pendaftar) {
    $stats = $pendaftar->getStatistics();
    Response::success('Statistics retrieved', $stats);
}

/**
 * Handle update status
 */
function handleUpdateStatus($pendaftar) {
    if (!Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    $uuid = Input::get('uuid');
    $status = Input::post('status');
    
    if (!$uuid || !$status) {
        Response::error('UUID and status are required');
    }
    
    if (!in_array($status, ['pending', 'approved', 'rejected'])) {
        Response::error('Invalid status');
    }
    
    // Check if pendaftar exists
    $existing = $pendaftar->find($uuid);
    if (!$existing) {
        Response::notFound('Pendaftar not found');
    }
    
    // Update status
    $result = $pendaftar->updateStatus($uuid, $status);
    
    if ($result) {
        Response::success('Status berhasil diupdate', $result);
    } else {
        Response::error('Gagal mengupdate status');
    }
}
?>
