<?php

declare(strict_types=1);

/*
 * Generates the TCPDF 7 font assets (tc-lib-pdf-font) when they are missing.
 *
 * TCPDF 7 does not ship font definitions; they must be built once after every
 * "composer install" / "composer update". This script is wired into this
 * repository's composer scripts. Projects that depend on this library must run
 * the equivalent step themselves (see README).
 */

$root = dirname(__DIR__);
$fontPkg = $root . '/vendor/tecnickcom/tc-lib-pdf-font';

if (!is_dir($fontPkg)) {
    fwrite(STDOUT, "tc-lib-pdf-font not installed, skipping font build\n");
    exit(0);
}

if (is_file($fontPkg . '/target/fonts/core/helvetica.json')) {
    fwrite(STDOUT, "TCPDF font assets already present\n");
    exit(0);
}

$cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($fontPkg . '/util/build_fonts.php');
passthru($cmd, $rc);
exit($rc);
