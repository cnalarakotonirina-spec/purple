<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'app' => [
        'path' => './assets/app.js',
        'entrypoint' => true,
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
    '@hotwired/turbo' => [
        'version' => '7.3.0',
    ],
    'bootstrap' => [
        'version' => '5.3.8',
    ],
    '@popperjs/core' => [
        'version' => '2.11.8',
    ],
    'bootstrap/dist/css/bootstrap.min.css' => [
        'version' => '5.3.8',
        'type' => 'css',
    ],
    'tsparticles' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-absorbers' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-destroy' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-emitters' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-emitters-shape-circle' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-emitters-shape-square' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-trail' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-roll' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/slim' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-text' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-tilt' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-twinkle' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-wobble' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/engine' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/basic' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-easing-quad' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-emoji' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-attract' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-bounce' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-bubble' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-connect' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-grab' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-pause' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-push' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-remove' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-repulse' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-external-slow' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-image' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-life' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-line' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/move-parallax' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-particles-attract' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-particles-collisions' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/interaction-particles-links' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-polygon' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-rotate' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-square' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-star' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-stroke-color' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/move-base' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/shape-circle' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-color' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-hex-color' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-hsl-color' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-opacity' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-out-modes' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/plugin-rgb-color' => [
        'version' => '3.9.1',
    ],
    '@tsparticles/updater-size' => [
        'version' => '3.9.1',
    ],
];
