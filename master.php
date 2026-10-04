#!/usr/bin/env php
<?php declare(strict_types=1);

$is_phar = fn(): bool => class_exists(Phar::class, false) && Phar::running();
if (!$is_phar) chdir(__DIR__);

$i = Composer\InstalledVersions::getRootPackage()['install_path'] ?? null;
define('BASE_PATH', str_starts_with($i, 'phar://') ? dirname(Phar::running(false)) : realpath($i) ?? dirname(__DIR__));
define('RUN_PATH', $is_phar ? dirname(Phar::running(false)) : getcwd());

require_once __DIR__ . '/vendor/autoload.php';

$ac = [];
$d = BASE_PATH . '/config';
if (is_dir($d)) foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::FOLLOW_SYMLINKS)) as $f) {
    if ($f->isDir() || $f->getExtension() !== 'php') continue;
    $c = include $f;
    foreach (array_reverse(explode(DIRECTORY_SEPARATOR, str_replace($d . DIRECTORY_SEPARATOR, '', $f->getBasename('.php')))) as $s) $c = [$s => $c];
    $ac = array_replace_recursive($ac, $c);
}

$cli = new localzet\Console($ac);
$cli->run();
