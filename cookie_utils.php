<?php
// PHP Cookie Utility Functions for MUN Registration System

/**
 * Set a cookie with specified name, value, and expiration days
 * @param string $name Cookie name
 * @param string $value Cookie value
 * @param int $days Expiration days (default: 30)
 * @param string $path Cookie path (default: '/')
 * @return bool True on success, false on failure
 */
function setCookiePHP($name, $value, $days = 30, $path = '/') {
    $expires = time() + ($days * 24 * 60 * 60);
    return setcookie($name, $value, $expires, $path, '', isset($_SERVER['HTTPS']), true);
}

/**
 * Get a cookie value by name
 * @param string $name Cookie name
 * @return string|null Cookie value or null if not found
 */
function getCookiePHP($name) {
    return $_COOKIE[$name] ?? null;
}

/**
 * Delete a cookie by name
 * @param string $name Cookie name
 * @param string $path Cookie path (default: '/')
 * @return bool True on success
 */
function deleteCookiePHP($name, $path = '/') {
    if (isset($_COOKIE[$name])) {
        unset($_COOKIE[$name]);
    }
    return setcookie($name, '', time() - 3600, $path);
}

/**
 * Check if a cookie exists
 * @param string $name Cookie name
 * @return bool True if cookie exists
 */
function hasCookiePHP($name) {
    return isset($_COOKIE[$name]);
}

/**
 * Set a cookie with JSON data
 * @param string $name Cookie name
 * @param mixed $data Data to store (will be JSON encoded)
 * @param int $days Expiration days (default: 30)
 * @return bool True on success
 */
function setCookieJSONPHP($name, $data, $days = 30) {
    try {
        $jsonString = json_encode($data);
        return setCookiePHP($name, $jsonString, $days);
    } catch (Exception $e) {
        error_log("Error setting cookie JSON: " . $e->getMessage());
        return false;
    }
}

/**
 * Get a cookie value as JSON object
 * @param string $name Cookie name
 * @return mixed|null Parsed JSON data or null
 */
function getCookieJSONPHP($name) {
    try {
        $cookieValue = getCookiePHP($name);
        if ($cookieValue === null) {
            return null;
        }
        return json_decode($cookieValue, true);
    } catch (Exception $e) {
        error_log("Error parsing cookie JSON: " . $e->getMessage());
        return null;
    }
}

/**
 * Save team ID to cookie after successful registration
 * @param int|string $teamId Team ID
 * @param int $days Expiration days (default: 365)
 * @return bool True on success
 */
function saveTeamIdCookiePHP($teamId, $days = 365) {
    return setCookiePHP('mun_team_id', (string)$teamId, $days);
}

/**
 * Get saved team ID from cookie
 * @return string|null Team ID or null
 */
function getTeamIdCookiePHP() {
    return getCookiePHP('mun_team_id');
}

/**
 * Save user preferences to cookies
 * @param array $preferences Preferences array
 * @param int $days Expiration days (default: 365)
 * @return bool True on success
 */
function saveUserPreferencesPHP($preferences, $days = 365) {
    return setCookieJSONPHP('mun_preferences', $preferences, $days);
}

/**
 * Get user preferences from cookies
 * @return array Preferences array (empty array if none)
 */
function getUserPreferencesPHP() {
    return getCookieJSONPHP('mun_preferences') ?? [];
}

/**
 * Set a session cookie (expires when browser closes)
 * @param string $name Cookie name
 * @param string $value Cookie value
 * @return bool True on success
 */
function setSessionCookiePHP($name, $value) {
    return setcookie($name, $value, 0, '/', '', isset($_SERVER['HTTPS']), true);
}

/**
 * Get all cookies as an array
 * @return array Array with all cookies
 */
function getAllCookiesPHP() {
    return $_COOKIE ?? [];
}

/**
 * Clear all MUN-related cookies
 * @return int Number of cookies cleared
 */
function clearAllMUNCookiesPHP() {
    $munCookies = ['mun_team_id', 'mun_preferences', 'form_registrationForm'];
    $cleared = 0;
    
    foreach ($munCookies as $cookieName) {
        if (hasCookiePHP($cookieName)) {
            deleteCookiePHP($cookieName);
            $cleared++;
        }
    }
    
    return $cleared;
}

/**
 * Log registration activity to cookie (for analytics)
 * @param string $action Action performed (e.g., 'registration', 'view_details')
 * @param mixed $data Additional data to log
 * @return bool True on success
 */
function logActivityCookiePHP($action, $data = null) {
    $activities = getCookieJSONPHP('mun_activities') ?? [];
    $activities[] = [
        'action' => $action,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    // Keep only last 50 activities
    if (count($activities) > 50) {
        $activities = array_slice($activities, -50);
    }
    
    return setCookieJSONPHP('mun_activities', $activities, 30);
}
?>

