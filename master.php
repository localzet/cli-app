#!/usr/bin/env php
<?php declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

$isPhar = class_exists(Phar::class, false) && Phar::running(false) !== '';
$installPath = Composer\InstalledVersions::getRootPackage()['install_path'] ?? __DIR__;
define('BASE_PATH', $isPhar ? dirname(Phar::running(false)) : (realpath($installPath) ?: __DIR__));
define('RUN_PATH', $isPhar ? dirname(Phar::running(false)) : __DIR__);
if (!$isPhar) {
    chdir(__DIR__);
}

$ac = [];
$d = BASE_PATH . '/config';
if (is_dir($d)) foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::FOLLOW_SYMLINKS)) as $f) {
    if ($f->isDir() || $f->getExtension() !== 'php') continue;
    $c = include $f;
    foreach (array_reverse(explode(DIRECTORY_SEPARATOR, str_replace($d . DIRECTORY_SEPARATOR, '', $f->getBasename('.php')))) as $s) $c = [$s => $c];
    $ac = array_replace_recursive($ac, $c);
}

$cli = new localzet\Console($ac);
if (is_dir(BASE_PATH . '/commands')) {
    $cli->installCommands(BASE_PATH . '/commands', 'CLI\\Commands');
}
$cli->run();
