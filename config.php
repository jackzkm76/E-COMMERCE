<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}
?>
<?php
define('PAYPAL_CLIENT_ID', 'AWi0gMBSAt_U0ovC1qnoj2KpFqDZjqj5Juutx9cTUj7OmZRKT1PaAlkC4n3F8BlNvbEDjDDcW-ERWHsn');
define('PAYPAL_SECRET', 'ECQxe6GbnnANwLmiWi9viHuHi_wAEequxBAc1c5QQhh-LMh4DaUGxLKJU7xQmr6bk8R7Pvokm_Zrt4kO');
define('PAYPAL_API_BASE', 'https://api-m.sandbox.paypal.com');
?>
