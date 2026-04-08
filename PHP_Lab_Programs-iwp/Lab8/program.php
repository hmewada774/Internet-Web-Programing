<?php
echo "========================================\n";
echo "   Lab 8: Cookies Implementation\n";
echo "========================================\n\n";

// Cookies require HTTP headers (setcookie must be before output).
// We simulate cookie logic with an array to show functionality in CLI.

$cookieStore = [];

function setCookie_sim(&$store, $name, $value, $expiry_secs) {
    $store[$name] = [
        "value"   => $value,
        "expires" => time() + $expiry_secs,
        "expires_fmt" => date("d-m-Y H:i:s", time() + $expiry_secs),
    ];
    echo "  Cookie SET   => $name = \"$value\" | Expires: {$store[$name]['expires_fmt']}\n";
}

function getCookie_sim($store, $name) {
    if (isset($store[$name]) && $store[$name]['expires'] > time()) {
        return $store[$name]['value'];
    }
    return null;
}

function deleteCookie_sim(&$store, $name) {
    if (isset($store[$name])) {
        unset($store[$name]);
        echo "  Cookie DELETE => \"$name\" removed.\n";
    }
}

// --- Store Preferences ---
echo "--- Setting Cookies ---\n";
setCookie_sim($cookieStore, "username",  "Ravi Kumar",     3600 * 24 * 7); // 7 days
setCookie_sim($cookieStore, "theme",     "dark",           3600 * 24 * 30); // 30 days
setCookie_sim($cookieStore, "language",  "English",        3600 * 24 * 30);
setCookie_sim($cookieStore, "last_visit", date("d-m-Y"),   3600 * 24);

// --- Retrieve & Display ---
echo "\n--- Retrieving Cookies ---\n";
$keys = ["username", "theme", "language", "last_visit", "nonexistent"];
foreach ($keys as $k) {
    $val = getCookie_sim($cookieStore, $k);
    echo "  $k => " . ($val !== null ? "\"$val\"" : "(not found / expired)") . "\n";
}

// --- Delete a Cookie ---
echo "\n--- Deleting Cookies ---\n";
deleteCookie_sim($cookieStore, "theme");
deleteCookie_sim($cookieStore, "username");

// --- Remaining Cookies ---
echo "\n--- Remaining Cookies ---\n";
if (empty($cookieStore)) {
    echo "  No cookies remaining.\n";
} else {
    foreach ($cookieStore as $k => $v) {
        echo "  $k => \"{$v['value']}\" (expires {$v['expires_fmt']})\n";
    }
}
echo "\n========================================\n";
