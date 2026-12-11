<?php

header("content-type: application/json");

$response = [
    "message" => "HELLO API",
    "status" => "ok"
];

echo json_encode($response);
