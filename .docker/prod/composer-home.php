<?php

/*
 * Configuration globale du Composer 1 embarqué par wsdltophp/packagegenerator, qui installe
 * wsdltophp/packagebase dans chaque package généré. Packagist ne répond plus à Composer 1 : sans ce
 * dépôt local, l'installation échoue et l'onglet « execution » des nouveaux packages reste vide.
 * Lancé à la construction de l'image ; la version est celle du composer.lock de l'application.
 */
$root = dirname(__DIR__, 2);
$package = null;
foreach (json_decode(file_get_contents($root.'/composer.lock'), true)['packages'] as $candidate) {
    if ('wsdltophp/packagebase' === $candidate['name']) {
        $package = $candidate;
    }
}
if (null === $package) {
    fwrite(STDERR, "wsdltophp/packagebase est absent de composer.lock\n");
    exit(1);
}
unset($package['source'], $package['notification-url']);
$package['dist'] = ['type' => 'path', 'url' => $root.'/vendor/wsdltophp/packagebase'];
$package['transport-options'] = ['symlink' => false];

echo json_encode([
    'repositories' => [
        ['type' => 'package', 'package' => $package],
        ['packagist.org' => false],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
