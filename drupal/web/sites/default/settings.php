<?php

/**
 * @file
 * Main settings file for local/dev environments.
 *
 * This project keeps configuration exports in ../config/sync and expects
 * environment-specific overrides to live in settings.local.php (gitignored).
 */

$databases = [];

// Default to SQLite for local development (no external DB required).
// You can override with settings.local.php or environment variables.
$sqlite_path = dirname(__DIR__) . '/default/files/.sqlite';
$databases['default']['default'] = [
  'driver' => 'sqlite',
  'database' => $sqlite_path,
  'prefix' => '',
];

$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'change-me-in-settings-local';

// Config sync directory lives outside the web root.
$settings['config_sync_directory'] = '../config/sync';

// Trusted host patterns can be overridden locally.
$settings['trusted_host_patterns'] = [
  '^localhost$',
  '^127\\.0\\.0\\.1$',
  '^::1$',
];

// Load local overrides (db credentials, hash_salt, dev services, etc).
if (file_exists(__DIR__ . '/settings.local.php')) {
  include __DIR__ . '/settings.local.php';
}

