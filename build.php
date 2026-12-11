
<?php

declare(strict_types=1);

$root = __DIR__;
$output = $root . '/dist';

$pages = [
    'index.php',
    'about.php',
    'services.php',
    'portfolio.php',
    'contact.php'
];

function removeDirectory(string $directory): void
{
    if (!is_dir($directory)) {
        return;
    }

    foreach (scandir($directory) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $path = $directory . DIRECTORY_SEPARATOR . $item;

        if (is_dir($path)) {
            removeDirectory($path);
        } else {
            unlink($path);
        }
    }

    rmdir($directory);
}

function copyDirectory(string $source, string $destination): void
{
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    foreach (scandir($source) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $from = $source . DIRECTORY_SEPARATOR . $item;
        $to = $destination . DIRECTORY_SEPARATOR . $item;

        if (is_dir($from)) {
            copyDirectory($from, $to);
        } else {
            copy($from, $to);
        }
    }
}

removeDirectory($output);
mkdir($output, 0755, true);

foreach ($pages as $page) {

    $file = $root . DIRECTORY_SEPARATOR . $page;

    if (!is_file($file)) {
        throw new RuntimeException("Missing page: $page");
    }

    // Render the PHP page.
    ob_start();

    include $file;

    $html = ob_get_clean();

    if ($html === false) {
        throw new RuntimeException("Failed rendering: $page");
    }

    // Change PHP navigation references to static HTML.
    $html = preg_replace(
        '/\.php(?=["\'?#\s])/i',
        '.html',
        $html
    );

    $outputName = preg_replace(
        '/\.php$/i',
        '.html',
        $page
    );

    file_put_contents(
        $output . DIRECTORY_SEPARATOR . $outputName,
        $html
    );

    echo "Generated: $outputName\n";
}

// Copy frontend assets.
copyDirectory(
    $root . '/assets',
    $output . '/assets'
);

// Static deployment marker.
file_put_contents(
    $output . '/.nojekyll',
    ''
);

echo "\nStatic website generated successfully!\n";
echo "Output directory: dist/\n";
