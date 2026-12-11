<?php
/**
 * Manual activation script to create database tables
 */

// Include WordPress
require_once('../../../wp-config.php');

// Include the main class
require_once('includes/class-mpti-chatbase.php');

// Create instance and run activation
$plugin = new MPTI_Chatbase();
$plugin->activate();

echo "Database tables created successfully!\n";
?>