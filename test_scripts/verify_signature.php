<?php

declare(strict_types=1);

const SIGNATURE_FILE = 'appinfo/signature.json';

if ($argc !== 2 || !is_file($argv[1] . '/' . SIGNATURE_FILE)) {
    fwrite(STDERR, "Usage: php verify_signature.php <extracted-app-directory>\n");
    exit(2);
}

$appDir = rtrim($argv[1], '/') . '/';
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($appDir, FilesystemIterator::SKIP_DOTS)
);

$actualHashes = [];
foreach ($files as $file) {
    $path = substr($file->getPathname(), strlen($appDir));
    if ($path !== SIGNATURE_FILE) {
        $actualHashes[$path] = hash_file('sha512', $file->getPathname());
    }
}

$signature = json_decode(file_get_contents($appDir . SIGNATURE_FILE), true, 512, JSON_THROW_ON_ERROR);
$signedHashes = $signature['hashes'];

$problems = [];
foreach ($signedHashes + $actualHashes as $path => $_) {
    if (!isset($actualHashes[$path])) {
        $problems[] = "FILE_MISSING  $path";
    } elseif (!isset($signedHashes[$path])) {
        $problems[] = "EXTRA_FILE    $path";
    } elseif ($signedHashes[$path] !== $actualHashes[$path]) {
        $problems[] = "INVALID_HASH  $path";
    }
}

if ($problems !== []) {
    fwrite(STDERR, implode("\n", $problems) . "\n");
    fwrite(STDERR, "App does not match signature.json. Re-sign the app before releasing.\n");
    exit(1);
}

echo 'Signature matches all ' . count($signedHashes) . " files\n";
