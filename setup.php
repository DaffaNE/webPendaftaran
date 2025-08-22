<?php
session_start();

// Define application state
define('APP_STATE', [
    'UNINITIALIZED' => 0,
    'CONFIG_MISSING' => 1,
    'DB_DISCONNECTED' => 2,
    'TABLES_MISSING' => 3,
    'READY' => 4
]);

function getApplicationState() {
    if (!file_exists('config/config.php')) {
        return APP_STATE['CONFIG_MISSING'];
    }

    require_once 'config/config.php';
    require_once 'classes/Database.php';

    try {
        $db = Database::getInstance();
        $connection = $db->getConnection();
        
        // Check essential tables
        $requiredTables = ['admin', 'pendaftar', 'departemen', 'events'];
        $missingTables = [];
        
        foreach ($requiredTables as $table) {
            $query = "SHOW TABLES LIKE '$table'";
            $result = $connection->query($query);
            if ($result->rowCount() === 0) {
                $missingTables[] = $table;
            }
        }
        
        if (!empty($missingTables)) {
            return APP_STATE['TABLES_MISSING'];
        }

        return APP_STATE['READY'];
    } catch (Exception $e) {
        return APP_STATE['DB_DISCONNECTED'];
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
                
            case 'check_requirements':
                $requirements = [
                    'php_version' => [
                        'required' => '7.4.0',
                        'current' => PHP_VERSION,
                        'status' => version_compare(PHP_VERSION, '7.4.0', '>=')
                    ],
                    'extensions' => [
                        'pdo_mysql' => extension_loaded('pdo_mysql'),
                        'mbstring' => extension_loaded('mbstring'),
                        'json' => extension_loaded('json')
                    ],
                    'permissions' => [
                        'config_dir' => is_writable('config') || (!file_exists('config') && is_writable('.')),
                        'uploads_dir' => is_writable('admin/uploads') || (!file_exists('admin/uploads') && is_writable('admin'))
                    ]
                ];
                echo json_encode(['success' => true, 'data' => $requirements]);
                break;

            case 'setup_database':
                // Removed database configuration case
                echo json_encode(['success' => false, 'error' => 'Database configuration has been disabled']);
                break;

            case 'migrate_database':
                try {
                    require_once 'config/config.php';
                    require_once 'classes/Database.php';
                    
                    $db = Database::getInstance();
                    $connection = $db->getConnection();
                    
                    // Check if tables already exist
                    $requiredTables = ['admin', 'pendaftar', 'departemen', 'events'];
                    $existingTables = [];
                    $logs = [];
                    
                    foreach ($requiredTables as $table) {
                        $query = "SHOW TABLES LIKE '$table'";
                        $result = $connection->query($query);
                        if ($result->rowCount() > 0) {
                            $existingTables[] = $table;
                            $logs[] = ["warning", "Table '$table' already exists"];
                        }
                    }
                    
                    if (!empty($existingTables)) {
                        // Some tables exist - ask for confirmation
                        echo json_encode([
                            'status' => 'confirm',
                            'message' => 'Some tables already exist. Running migration might overwrite existing data.',
                            'logs' => $logs,
                            'existingTables' => $existingTables
                        ]);
                        exit;
                    }
                    
                    // Execute migration from SQL file
                    $sql = file_get_contents('database/teman_relawan.sql');
                    $statements = explode(';', $sql);
                    
                    foreach ($statements as $statement) {
                        if (trim($statement)) {
                            $connection->exec($statement);
                            // Extract table name from CREATE TABLE statement
                            if (preg_match('/CREATE TABLE `?(\w+)`?/i', $statement, $matches)) {
                                $logs[] = ["success", "Created table: {$matches[1]}"];
                            }
                        }
                    }
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Migration completed successfully',
                        'logs' => $logs
                    ]);
                } catch (Exception $e) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => $e->getMessage(),
                        'logs' => [["error", "Migration failed: " . $e->getMessage()]]
                    ]);
                }
                break;
        }
        exit;
    }
}

$appState = getApplicationState();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Teman Relawan Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body class="bg-gradient-to-br from-gray-900 to-gray-800 min-h-screen text-gray-100">
    <div class="min-h-screen flex flex-col items-center justify-center py-12 px-4">
        <!-- Header with enhanced design -->
        <div class="text-center mb-12 relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 blur-3xl -z-10"></div>
            <h1 class="text-5xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                Teman Relawan Indonesia
            </h1>
            <p class="text-xl text-gray-400 flex items-center justify-center gap-3">
                <span class="w-12 h-[1px] bg-gradient-to-r from-transparent to-gray-500"></span>
                System Setup & Configuration
                <span class="w-12 h-[1px] bg-gradient-to-l from-transparent to-gray-500"></span>
            </p>
        </div>

        <!-- Main Setup Interface -->
        <div class="w-full max-w-6xl">
            <!-- Setup Interface Container -->
            <div class="bg-gray-800/90 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50">
                <!-- Status Overview -->
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-700 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">Configuration</h3>
                            <i class="fas <?php echo $appState >= APP_STATE['CONFIG_MISSING'] ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500'; ?>"></i>
                        </div>
                    </div>
                <div class="bg-gray-700 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Database</h3>
                        <i class="fas <?php echo $appState >= APP_STATE['DB_DISCONNECTED'] ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500'; ?>"></i>
                    </div>
                </div>
                <div class="bg-gray-700 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Tables</h3>
                        <i class="fas <?php echo $appState >= APP_STATE['TABLES_MISSING'] ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500'; ?>"></i>
                    </div>
                </div>
                <div class="bg-gray-700 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">System</h3>
                        <i class="fas <?php echo $appState === APP_STATE['READY'] ? 'fa-check-circle text-green-500' : 'fa-spinner fa-spin text-yellow-500'; ?>"></i>
                    </div>
                </div>
            </div>

            <!-- Setup Actions -->
            <div class="space-y-6">
                <!-- Requirements Check -->
                <div class="bg-gray-700 rounded-lg p-6" id="requirementsSection">
                    <h2 class="text-xl font-semibold mb-4">System Requirements</h2>
                    <div id="requirementsContent" class="space-y-4">
                        <!-- Filled by JavaScript -->
                    </div>
                </div>

                <!-- Migration Section -->
                <div class="bg-gray-700 rounded-lg p-6" id="migrationSection">
                    <h2 class="text-xl font-semibold mb-4">Database Migration</h2>
                    <div class="space-y-4">
                        <button id="migrateBtn" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg hover:from-green-600 hover:to-emerald-700 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-emerald-500/50 flex items-center justify-center gap-2">
                            <i class="fas fa-database"></i>
                            <span>Run Migration</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        
                        <!-- Confirmation Dialog -->
                        <div id="confirmDialog" class="hidden bg-yellow-900/50 border border-yellow-600 rounded-lg p-4">
                            <div class="flex items-center gap-2 text-yellow-400 mb-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p class="font-semibold">Existing Tables Detected</p>
                            </div>
                            <p class="text-yellow-200 text-sm mb-4">Some tables already exist. Running migration might overwrite existing data. Do you want to continue?</p>
                            <div class="flex gap-3">
                                <button id="confirmMigrate" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded flex items-center gap-2 transition-colors">
                                    <i class="fas fa-check"></i>Continue
                                </button>
                                <button id="cancelMigrate" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded flex items-center gap-2 transition-colors">
                                    <i class="fas fa-times"></i>Cancel
                                </button>
                            </div>
                        </div>

                        <!-- Migration Log -->
                        <div id="migrationLog" class="hidden">
                            <div class="bg-gray-900 rounded-lg overflow-hidden">
                                <!-- Log Header -->
                                <div class="bg-gray-800 p-3 flex items-center justify-between">
                                    <span class="font-mono text-sm text-gray-400">Migration Log</span>
                                    <div class="flex items-center gap-2">
                                        <div id="logStatus" class="flex items-center gap-2 text-sm">
                                            <i class="fas fa-circle-notch fa-spin text-blue-400"></i>
                                            <span class="text-blue-400">Processing...</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Log Content -->
                                <div class="p-4 font-mono text-sm space-y-2 max-h-64 overflow-y-auto" id="logContent">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Section -->
                <?php if ($appState === APP_STATE['READY']): ?>
                <div class="bg-gray-700 rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4">System Ready</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="/webPendaftaran/frontEnd/" class="group bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-6 py-4 rounded-lg hover:from-blue-600 hover:to-cyan-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-blue-500/50 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-home transform group-hover:-translate-y-1 transition-transform"></i>
                            <span>Frontend Portal</span>
                            <i class="fas fa-chevron-right opacity-0 group-hover:opacity-100 transform group-hover:translate-x-1 transition-all"></i>
                        </a>
                        <a href="/webPendaftaran/admin/" class="group bg-gradient-to-r from-purple-500 to-indigo-500 text-white px-6 py-4 rounded-lg hover:from-purple-600 hover:to-indigo-600 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-purple-500/50 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-cog transform group-hover:rotate-45 transition-transform"></i>
                            <span>Admin Dashboard</span>
                            <i class="fas fa-chevron-right opacity-0 group-hover:opacity-100 transform group-hover:translate-x-1 transition-all"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            </div>

            </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            checkRequirements();
            setupFormHandlers();
        });

        async function checkRequirements() {
            try {
                const response = await fetch('setup.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=check_requirements'
                });
                const data = await response.json();
                
                if (data.success) {
                    displayRequirements(data.data);
                }
            } catch (error) {
                console.error('Error checking requirements:', error);
            }
        }

        function displayRequirements(requirements) {
            const content = document.getElementById('requirementsContent');
            content.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h3 class="font-medium mb-2">PHP Version</h3>
                        <div class="flex items-center">
                            <i class="fas ${requirements.php_version.status ? 'fa-check text-green-500' : 'fa-times text-red-500'} mr-2"></i>
                            <span>${requirements.php_version.current} (Required: ${requirements.php_version.required})</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-medium mb-2">Required Extensions</h3>
                        ${Object.entries(requirements.extensions).map(([ext, status]) => `
                            <div class="flex items-center">
                                <i class="fas ${status ? 'fa-check text-green-500' : 'fa-times text-red-500'} mr-2"></i>
                                <span>${ext}</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function setupFormHandlers() {
            const migrateBtn = document.getElementById('migrateBtn');

            let migrationInProgress = false;
            
            function updateLogStatus(type, message) {
                const logStatus = document.getElementById('logStatus');
                const statusMap = {
                    'processing': ['fa-circle-notch fa-spin', 'text-blue-400', 'Processing...'],
                    'success': ['fa-check-circle', 'text-green-400', 'Completed'],
                    'error': ['fa-times-circle', 'text-red-400', 'Failed'],
                    'warning': ['fa-exclamation-circle', 'text-yellow-400', 'Warning']
                };
                
                const [icon, color, text] = statusMap[type];
                logStatus.innerHTML = `
                    <i class="fas ${icon} ${color}"></i>
                    <span class="${color}">${message || text}</span>
                `;
            }

            function appendLog(type, message) {
                const logContent = document.getElementById('logContent');
                const typeStyles = {
                    'success': 'text-green-400',
                    'error': 'text-red-400',
                    'warning': 'text-yellow-400',
                    'info': 'text-blue-400'
                };
                
                const iconMap = {
                    'success': 'fa-check-circle',
                    'error': 'fa-times-circle',
                    'warning': 'fa-exclamation-triangle',
                    'info': 'fa-info-circle'
                };

                const logEntry = document.createElement('div');
                logEntry.className = 'flex items-start gap-2 ' + (typeStyles[type] || 'text-gray-400');
                logEntry.innerHTML = `
                    <i class="fas ${iconMap[type] || 'fa-arrow-right'} mt-1"></i>
                    <span>${message}</span>
                `;
                
                logContent.appendChild(logEntry);
                logContent.scrollTop = logContent.scrollHeight;
            }

            async function runMigration(force = false) {
                if (migrationInProgress) return;
                migrationInProgress = true;
                
                const log = document.getElementById('migrationLog');
                const confirmDialog = document.getElementById('confirmDialog');
                log.classList.remove('hidden');
                confirmDialog.classList.add('hidden');
                
                document.getElementById('logContent').innerHTML = '';
                updateLogStatus('processing');
                appendLog('info', 'Starting database migration...');

                try {
                    const response = await fetch('setup.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `action=migrate_database${force ? '&force=1' : ''}`
                    });
                    const data = await response.json();
                    
                    if (data.status === 'confirm' && !force) {
                        // Show confirmation dialog
                        confirmDialog.classList.remove('hidden');
                        data.logs.forEach(([type, message]) => appendLog(type, message));
                        updateLogStatus('warning', 'Confirmation Required');
                    } else if (data.status === 'success') {
                        // Show success logs
                        data.logs.forEach(([type, message]) => appendLog(type, message));
                        appendLog('success', 'Migration completed successfully!');
                        updateLogStatus('success');
                        setTimeout(() => window.location.reload(), 2000);
                    } else {
                        // Show error logs
                        data.logs.forEach(([type, message]) => appendLog(type, message));
                        updateLogStatus('error', 'Migration Failed');
                    }
                } catch (error) {
                    appendLog('error', 'Migration failed: ' + error.message);
                    updateLogStatus('error', 'Migration Failed');
                }
                
                migrationInProgress = false;
            }

            migrateBtn?.addEventListener('click', () => runMigration());
            
            document.getElementById('confirmMigrate')?.addEventListener('click', () => runMigration(true));
            document.getElementById('cancelMigrate')?.addEventListener('click', () => {
                document.getElementById('confirmDialog').classList.add('hidden');
                document.getElementById('migrationLog').classList.add('hidden');
            });
        }
    </script>
</body>
</html>
