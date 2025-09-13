<?php
// Simple login endpoint (demo only).
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$data = $_POST;
$identifier = trim($data['identifier'] ?? ''); // username or email
$password = $data['password'] ?? '';

if (!$identifier || !$password) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing identifier or password']);
  exit;
}

$usersFile = __DIR__ . '/users.json';
if (!file_exists($usersFile)) {
  http_response_code(401);
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

$users = json_decode(file_get_contents($usersFile), true) ?: [];

foreach ($users as $u) {
  if (strcasecmp($u['username'], $identifier) === 0 || strcasecmp($u['email'], $identifier) === 0) {
    if (password_verify($password, $u['password'])) {
      // Demo session token (not secure). In production use proper session store.
      $token = bin2hex(random_bytes(16));
      echo json_encode(['ok' => true, 'token' => $token, 'user' => ['id' => $u['id'], 'username' => $u['username']]]);
      exit;
    } else {
      break;
    }
  }
}

http_response_code(401);
echo json_encode(['error' => 'Invalid credentials']);
?>