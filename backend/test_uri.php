<?php
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Base Path: /Quickbite/backend/<br>";
$basePath = '/Quickbite/backend/';
$path = str_replace($basePath, '', $_SERVER['REQUEST_URI']);
echo "Path after base removal: " . $path . "<br>";
$path = explode('?', $path)[0];
echo "Final path: " . $path . "<br>";
?>
