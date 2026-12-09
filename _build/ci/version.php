<?php
/**
 * Print package version and signature for $GITHUB_OUTPUT.
 * Usage: php _build/ci/version.php [tag]
 */
$root = dirname(__DIR__, 2) . '/';
$config = [];
require $root . '_build/build.config.php';
// build.config.php defines constants, not array; read via constants
$version = PKG_VERSION;
$release = PKG_RELEASE;
$signature = PKG_NAME_LOWER . '-' . $version . '-' . $release;
$tag = isset($argv[1]) ? trim($argv[1]) : '';
if ($tag !== '' && $tag !== 'v' . $version && $tag !== 'v' . $version . '-' . $release) {
    fwrite(STDERR, "Tag {$tag} does not match version {$version}\n");
    exit(1);
}
echo "version={$version}\n";
echo "signature={$signature}\n";
