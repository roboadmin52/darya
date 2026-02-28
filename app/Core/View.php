<?php

namespace App\Core;

class View {
    public static function render($view, $data = [], $layout = 'app') {
        extract($data);
        ob_start();
        $viewFile = __DIR__ . "/../../views/{$view}.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "View not found: {$view}";
        }
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = __DIR__ . "/../../views/layouts/{$layout}.php";
            if (file_exists($layoutFile)) {
                include $layoutFile;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    public static function partial($partial, $data = []) {
        extract($data);
        $partialFile = __DIR__ . "/../../views/layouts/partials/{$partial}.php";
        if (file_exists($partialFile)) {
            include $partialFile;
        }
    }

    public static function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    public static function redirect($url, $flash = []) {
        foreach ($flash as $key => $message) {
            Session::flash($key, $message);
        }
        if (php_sapi_name() !== 'cli') {
            header("Location: {$url}");
            exit;
        }
    }
}
