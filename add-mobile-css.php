<?php
/**
 * Script to add mobile CSS to all PHP files in the project
 * Run this once to ensure all pages have mobile responsiveness
 */

$directory = __DIR__;
$mobileCSS = '<link href="css/mobile.css" rel="stylesheet" type="text/css">' . "\n" . 
             '    <link href="css/mobile-enhanced.css" rel="stylesheet" type="text/css">';

// Get all PHP files
$phpFiles = glob($directory . '/*.php');

foreach ($phpFiles as $file) {
    $filename = basename($file);
    
    // Skip this script itself
    if ($filename === 'add-mobile-css.php') {
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Check if mobile CSS is already included
    if (strpos($content, 'mobile.css') !== false) {
        echo "Mobile CSS already exists in: $filename\n";
        continue;
    }
    
    // Check if this is an HTML/PHP file with head section
    if (strpos($content, '</head>') !== false) {
        // Add mobile CSS before closing head tag
        $newContent = str_replace('</head>', '    ' . $mobileCSS . "\n</head>", $content);
        
        if ($newContent !== $content) {
            file_put_contents($file, $newContent);
            echo "Added mobile CSS to: $filename\n";
        }
    } else {
        echo "No head section found in: $filename\n";
    }
}

echo "\nMobile CSS addition complete!\n";
?>