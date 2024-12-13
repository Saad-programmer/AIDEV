<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;

define('DB_CONFIG', [
    'host' => 'localhost',
    'db' => 'calen',
    'user' => 'root',
    'pass' => '',
]);

// Use the actual values for cloud_name, api_key, and api_secret
Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dde81omd9',  // Replace with your actual Cloudinary cloud name
        'api_key' => '225839795417274', // Replace with your actual Cloudinary API key
        'api_secret' => 'fDoFtsZs_rn0AITOfgJfXA0e8_I', // Replace with your actual Cloudinary API secret
    ],
    'url' => [
        'secure' => true
    ]
]);
?>
