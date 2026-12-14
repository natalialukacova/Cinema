<?php

namespace App\Core;

class View
{
    // Store data shared between different pages
    private static array $shared = [];

    // Add data that can be used by all views
    public static function share(array $data): void
    {
        self::$shared = array_merge(self::$shared, $data);
    }

    // Render a page inside the main layout
    public static function render(string $view, array $data = []): void
    {
        // Find the requested view file
        $viewFile = __DIR__ . "/../../views/" . $view . ".php";

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View not found: " . $view);
        }

        // Make shared and page-specific data available as variables
        extract(array_merge(self::$shared, $data), EXTR_SKIP);

        // Capture the HTML output of the requested view
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Insert the page content into the main layout
        require __DIR__ . "/../../views/layouts/main.php";
    }
}
