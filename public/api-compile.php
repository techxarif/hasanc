<?php
// Start output buffering to catch any stray PHP warnings, notices, or errors
ob_start();

// Disable direct error display so it never leaks HTML into our JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

try {
    $engine_path = __DIR__ . '/../compiler/Engine.php';

    if (!file_exists($engine_path)) {
        throw new \Exception('Engine.php not found at path: ' . $engine_path);
    }

    require_once $engine_path;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new \Exception('Invalid request method.');
    }

    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    $code = $input['code'] ?? '';

    // Run the compiler engine
    $compiled_js = \HasanC\Engine::compile($code);

    // Clean any accidental output buffered so far
    ob_clean();

    echo json_encode([
        'success' => true,
        'js' => $compiled_js
    ]);
    exit;

} catch (\Throwable $e) {
    // Clean buffer so HTML errors don't leak out, return clean JSON instead
    ob_clean();

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
    exit;
}