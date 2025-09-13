<?php
// Simple signup endpoint (demo only).
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$data = $_POST;
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$email || !$password) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing username, email or password']);
  exit;
}

$usersFile = __DIR__ . '/users.json';
$users = [];

if (file_exists($usersFile)) {
  $content = file_get_contents($usersFile);
  $users = json_decode($content, true) ?: [];
}

// Simple uniqueness checks
foreach ($users as $u) {
  if (strcasecmp($u['username'], $username) === 0) {
    http_response_code(409);
    echo json_encode(['error' => 'Username already exists']);
    exit;
  }
  if (strcasecmp($u['email'], $email) === 0) {
    http_response_code(409);
    echo json_encode(['error' => 'Email already registered']);
    exit;
  }
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$new = [
  'id' => uniqid('u_', true),
  'username' => $username,
  'email' => $email,
  'password' => $hash,
  'created_at' => date('c')
];

$users[] = $new;
if (file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT))) {
  echo json_encode(['ok' => true, 'user' => ['id' => $new['id'], 'username' => $username, 'email' => $email]]);
} else {
  http_response_code(500);
  echo json_encode(['error' => 'Could not save user']);
}
?>