<?php

// Simple healthcheck endpoint for Railway
// Place this in public/health.php

// Check if the application is running
try {
    // Basic Laravel bootstrap
    require_once __DIR__ . '/../bootstrap/app.php';
    
    // Simple response
    header('Content-Type: application/json');
    http_response_code(200);
    
    echo json_encode([
        'status' => 'healthy',
        'timestamp' => date('Y-m-d H:i:s'),
        'service' => 'LuxeMotors Laravel App',
        'version' => '1.0.0'
    ]);
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    
    echo json_encode([
        'status' => 'unhealthy',
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}