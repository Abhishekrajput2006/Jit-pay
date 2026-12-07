<?php
// LOCAL DEVELOPMENT DEFAULTS. Replace these credentials on your hosting server.
return [
  'db_host' => getenv('JITPAY_DB_HOST') ?: '127.0.0.1',
  'db_name' => getenv('JITPAY_DB_NAME') ?: 'jitpay',
  'db_user' => getenv('JITPAY_DB_USER') ?: 'root',
  'db_pass' => getenv('JITPAY_DB_PASS') ?: '',
  'session_secure' => (getenv('JITPAY_HTTPS') ?: '0') === '1',
];
