<?php
/**
 * API for MTS Anwarul Hidayah Website
 * Uses MySQL Database
 */

require_once 'db.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$type = $_GET['type'] ?? '';

if (!$type) {
    http_response_code(400);
    echo json_encode(['error' => 'Type parameter required']);
    exit;
}

// Validasi tipe data yang diperbolehkan
$allowedTypes = ['news', 'teachers', 'programs', 'extracurricular'];
if (!in_array($type, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid type parameter']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $data = getAllData($type);
            echo json_encode($data);
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid JSON']);
                break;
            }
            $result = insertData($type, $input);
            echo json_encode($result);
            break;

        case 'PUT':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID parameter required']);
                break;
            }
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid JSON']);
                break;
            }
            $result = updateData($type, $id, $input);
            if ($result) {
                echo json_encode($result);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Item not found']);
            }
            break;

        case 'DELETE':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID parameter required']);
                break;
            }
            $result = deleteData($type, $id);
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Item not found']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

/**
 * Insert new data
 */
function insertData($type, $data) {
    global $pdo, $db_connected;
    
    if (!$db_connected || !$pdo) {
        return ['error' => 'Database not connected'];
    }
    
    try {
        // Map incoming data to correct column names based on table type
        $mappedData = mapDataToColumns($type, $data);
        
        $columns = [];
        $values = [];
        $placeholders = [];
        
        foreach ($mappedData as $key => $value) {
            $columns[] = $key;
            $values[] = $value;
            $placeholders[] = '?';
        }
        
        if (empty($columns)) {
            return ['error' => 'No data to insert'];
        }
        
        $sql = "INSERT INTO {$type} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        
        $data['id'] = $pdo->lastInsertId();
        return $data;
    } catch (Exception $e) {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Map incoming data to correct column names based on table type
 */
function mapDataToColumns($type, $data) {
    $mapped = [];
    
    switch ($type) {
        case 'news':
            // Map: title -> title, description -> description, date -> date, image -> image
            if (isset($data['title'])) $mapped['title'] = $data['title'];
            if (isset($data['description'])) $mapped['description'] = $data['description'];
            if (isset($data['date'])) $mapped['date'] = $data['date'];
            if (isset($data['image'])) $mapped['image'] = $data['image'];
            break;
            
        case 'teachers':
            // Map: title -> name (for compatibility), name -> name, subject -> subject, image -> image
            if (isset($data['title'])) $mapped['name'] = $data['title'];
            if (isset($data['name'])) $mapped['name'] = $data['name'];
            if (isset($data['subject'])) $mapped['subject'] = $data['subject'];
            if (isset($data['image'])) $mapped['image'] = $data['image'];
            break;
            
        case 'programs':
            // Map: title -> title, description -> description, image -> image
            if (isset($data['title'])) $mapped['title'] = $data['title'];
            if (isset($data['description'])) $mapped['description'] = $data['description'];
            if (isset($data['image'])) $mapped['image'] = $data['image'];
            break;
            
        case 'extracurricular':
            // Map: title -> title, description -> description, image -> image
            if (isset($data['title'])) $mapped['title'] = $data['title'];
            if (isset($data['description'])) $mapped['description'] = $data['description'];
            if (isset($data['image'])) $mapped['image'] = $data['image'];
            break;
    }
    
    return $mapped;
}

/**
 * Update existing data
 */
function updateData($type, $id, $data) {
    global $pdo, $db_connected;
    
    if (!$db_connected || !$pdo) {
        return false;
    }
    
    try {
        // Map incoming data to correct column names based on table type
        $mappedData = mapDataToColumns($type, $data);
        
        $setParts = [];
        $values = [];
        
        foreach ($mappedData as $key => $value) {
            $setParts[] = "{$key} = ?";
            $values[] = $value;
        }
        
        if (empty($setParts)) {
            return false;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE {$type} SET " . implode(', ', $setParts) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("SELECT * FROM {$type} WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        }
        
        return false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Delete data
 */
function deleteData($type, $id) {
    global $pdo, $db_connected;
    
    if (!$db_connected || !$pdo) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM {$type} WHERE id = ?");
        $stmt->execute([$id]);
        
        return $stmt->rowCount() > 0;
    } catch (Exception $e) {
        return false;
    }
}
?>
