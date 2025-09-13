<?php
// Simple upload handler. Save file to uploads/ and append metadata to videos.json
// NOTE: Demo only — no authentication or thorough validation.
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

if (!isset($_FILES['file'])) {
  http_response_code(400);
  echo json_encode(['error' => 'No file uploaded']);
  exit;
}

$allowed = ['video/mp4'=>'mp4','video/webm'=>'webm','video/ogg'=>'ogv'];
$file = $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
  http_response_code(400);
  echo json_encode(['error' => 'Upload error: ' . $file['error']]);
  exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$ext = $allowed[$mime] ?? pathinfo($file['name'], PATHINFO_EXTENSION);
if (!in_array($ext, ['mp4','webm','ogv'])) {
  http_response_code(400);
  echo json_encode(['error' => 'Unsupported file type']);
  exit;
}

$uploadsDir = __DIR__ . '/uploads';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

$basename = uniqid('v_') . '.' . $ext;
$dest = $uploadsDir . '/' . $basename;

if (!move_uploaded_file($file['tmp_name'], $dest)) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to move uploaded file']);
  exit;
}

$videosFile = __DIR__ . '/videos.json';
$videos = [];
if (file_exists($videosFile)) {
  $videos = json_decode(file_get_contents($videosFile), true) ?: [];
}

$meta = [
  'id' => uniqid('vid_', true),
  'title' => trim($_POST['title'] ?? $file['name']),
  'uploader' => trim($_POST['uploader'] ?? 'Anonymous'),
  'category' => trim($_POST['category'] ?? 'Miscellaneous'),
  'file' => 'uploads/' . $basename,
  'type' => $mime,
  'poster' => trim($_POST['poster'] ?? ''),
  'created_at' => date('c')
];

array_unshift($videos, $meta); // newest first
if (file_put_contents($videosFile, json_encode($videos, JSON_PRETTY_PRINT))) {
  echo json_encode(['ok' => true, 'video' => $meta]);
} else {
  http_response_code(500);
  echo json_encode(['error' => 'Could not save metadata']);
}
?>