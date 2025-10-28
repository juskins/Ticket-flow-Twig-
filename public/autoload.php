<?php
/**
 * Simple autoloader for the project
 * This allows the app to work without Composer if Twig is manually installed
 */

spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'App\\';
    
    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/../src/';
    
    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators, append with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Try to load Composer autoloader if it exists
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require $composerAutoload;
} else {
    // Manual Twig loader for when Composer is not available
    $twigPath = __DIR__ . '/../vendor/twig/twig/src';
    if (is_dir($twigPath)) {
        require_once $twigPath . '/Environment.php';
        require_once $twigPath . '/Loader/FilesystemLoader.php';
        require_once $twigPath . '/Extension/DebugExtension.php';
        // Add more Twig files as needed
    } else {
        die('Twig library not found. Please run "composer install" or download Twig manually to vendor/twig/twig/');
    }
}
