<?php
/**
 * Runs before the tests. WordPress is not loaded.
 *
 * @package EmberOak
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Our files stop unless this is set, as it would be inside WordPress.
define( 'ABSPATH', __DIR__ . '/' );

require_once __DIR__ . '/../plugins/ember-oak-blocks/inc/class-free-delivery-rule.php';
