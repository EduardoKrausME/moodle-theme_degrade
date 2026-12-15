<?php

require_once("../../../../config.php");
require_once("../editor-lib.php");

$path = required_param("path", PARAM_ALPHANUMEXT);
if (!preg_match("/^[a-zA-Z0-9-]+$/D", $path)) {
    throw new invalid_parameter_exception("Invalid preview template");
}

if (file_exists(__DIR__ . "/{$path}/preview.html")) {
    header("Location: {$path}/preview.html");
    die;
} else if (file_exists(__DIR__ . "/{$path}/editor.html")) {
    echo "<!DOCTYPE html>
            <html lang=\"en\">
            <head>
                <meta charset=\"UTF-8\">
                <title>Preview</title>
                <link rel=\"stylesheet\" href=\"../css/bootstrap.css\">
                <link rel=\"stylesheet\" href=\"{$path}/style.css\">
            </head>
            <body style=\"background: linear-gradient(135deg, #f9fafb, #f0f4f8);\">";
    $html = file_get_contents(__DIR__ . "/{$path}/editor.html");
    echo theme_degrade_replace_lang_by_string($html, "en");
    echo "</body></html>";
} else {
    echo "{$path} not found";
}
