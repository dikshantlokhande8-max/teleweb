<?php

$botToken = "8760139147:AAGBCowJwAzkZBiPM4G84oEpV2m-O4h40Zw";
$chatId = "6428908952";

$name = htmlspecialchars($_POST['name']);
$age = htmlspecialchars($_POST['age']);

$message = "📋 New Form Submission\n\n";
$message .= "👤 Name: $name\n";
$message .= "🎂 Age: $age";

$url = "https://api.telegram.org/bot$botToken/sendMessage";

$data = [
    "chat_id" => $chatId,
    "text" => $message
];

$options = [
    "http" => [
        "header" => "Content-Type: application/x-www-form-urlencoded\r\n",
        "method" => "POST",
        "content" => http_build_query($data),
    ],
];

$context = stream_context_create($options);
file_get_contents($url, false, $context);

// Redirect back after sending
header("Location: index.html");
exit;
?>