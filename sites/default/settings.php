<?php

/**
 * @file
 * Drupal site configuration file.
 */

/**
 * Database settings.
 */
$databases['default']['default'] = array (
  'database' => 'drupal10',
  'username' => 'drupal_user',
  'password' => 'your_password',
  'host' => 'localhost',
  'port' => '3306',
  'driver' => 'mysql',
  'prefix' => '',
  'collation' => 'utf8mb4_general_ci',
);

/**
 * Trusted Host Patterns
 * Prevent HTTP Host header attacks by restricting the domains that can access your site.
 */
$settings['trusted_host_patterns'] = array(
  '^ec2-44-203-157-240\.compute-1\.amazonaws\.com$',  // Your EC2 public IP or domain
  '^localhost$',  // Localhost for local development
  '^127\.0\.0\.1$', // Allow 127.0.0.1 for testing
);

/**
 * Configure PHP settings.
 */
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');
ini_set('upload_max_filesize', '64M');
ini_set('post_max_size', '64M');
ini_set('max_input_vars', '5000');

/**
 * File system settings.
 */
$config['system.file']['path']['temporary'] = '/tmp'; // Temp files location
$config['system.file']['path']['public'] = 'sites/default/files'; // Public files location
$config['system.file']['path']['private'] = 'sites/default/private'; // Private files location

/**
 * Hash Salt for extra security.
 */
$settings['hash_salt'] = 'random_generated_salt';  // You can generate a salt at https://www.drupal.org/salt

/**
 * Prevents caching of settings.
 */
$settings['container_yamls'][] = DRUPAL_ROOT . '/sites/default/services.yml';

/**
 * Enable the Error Handling and Logging.
 */
$config['system.logging']['error_level'] = 'hide'; // 'all' for development, 'hide' for production

/**
 * Local Development Configuration.
 */
if (file_exists($app_root . '/sites/default/local.settings.php')) {
  include $app_root . '/sites/default/local.settings.php';
}

/**
 * Include the settings_local.php file for local overrides.
 */
if (file_exists($app_root . '/sites/default/settings.local.php')) {
  include $app_root . '/sites/default/settings.local.php';
}

/**
 * Maintenance mode.
 * Set to TRUE if you are doing updates or installs.
 */
$settings['maintenance_mode'] = FALSE;

/**
 * Perform additional sanity checks.
 */
$settings['install_profile'] = 'standard';

/**
 * Configure caching settings.
 * Set caching settings as per your production environment requirements.
 */
$config['system.performance']['cache']['page']['max_age'] = 86400; // 24 hours cache

/**
 * Environment-specific settings (e.g. for different environments: local, staging, production).
 * You can configure this based on your needs.
 */
if ($_SERVER['SERVER_NAME'] == 'ec2-44-203-157-240.compute-1.amazonaws.com') {
  // Set production environment-specific settings here.
  $settings['trusted_host_patterns'] = array(
    '^ec2-44-203-157-240\.compute-1\.amazonaws\.com$',
  );
}

/**
 * Update specific files and paths if required (for example, file upload limits).
 */
$config['system.file']['path']['temporary'] = '/tmp';
$config['system.file']['path']['public'] = 'sites/default/files';

/**
 * Allow the site to run in the background in the case of an error.
 */
$settings['devel_log'] = 'syslog';

/**
 * Use a separate database for caching.
 * This can be used to improve performance in high traffic sites.
 * Uncomment the below section to use a separate database for cache.
 */
// $databases['cache']['default'] = array (
//   'database' => 'drupal_cache',
//   'username' => 'cache_user',
//   'password' => 'your_cache_password',
//   'host' => 'localhost',
//   'port' => '3306',
//   'driver' => 'mysql',
// );

/**
 * Optional: Enable file-based caching for faster page loads in development.
 */
// $settings['cache_backends'][] = 'sites/default/files/private/cache.php';
