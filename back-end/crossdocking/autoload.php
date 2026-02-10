<?php
spl_autoload_register(function ($class) {
    $prefixes = [
        'PhpOffice\\PhpSpreadsheet\\' => __DIR__ . '/../../lib/PhpOffice/PhpSpreadsheet/src/PhpSpreadsheet/',
        'PhpOffice\\Common\\'         => __DIR__ . '/../../lib/PhpOffice/Common/src/Common/',
        'Matrix\\'                    => __DIR__ . '/../../lib/PhpOffice/Matrix/src/',
        'Complex\\'                   => __DIR__ . '/../../lib/PhpOffice/Complex/src/',
        'Psr\\SimpleCache\\'          => __DIR__ . '/../../lib/PhpOffice/SimpleCache/src/',
    ];

    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});
?>
