<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// File to save notes
$file = "notes.json";

// SAVE - pag POST from JS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notes'])) {
    $data = ["notes" => $_POST['notes'], "updated" => date("Y-m-d H:i:s")];
    file_put_contents($file, json_encode($data));
    echo json_encode(["status" => "ok", "message" => "Saved via PHP! ✅"]);
    exit;
}

// LOAD - pag GET from JS
if (file_exists($file)) {
    echo file_get_contents($file);
} else {
    echo json_encode(["notes" => "", "message" => "No notes yet"]);
}
?>