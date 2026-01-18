// Cookie Utility Functions for MUN Registration System

/**
 * Set a cookie with specified name, value, and expiration days
 * @param {string} name - Cookie name
 * @param {string} value - Cookie value
 * @param {number} days - Expiration days (default: 30)
 * @param {string} path - Cookie path (default: '/')
 */
function setCookie(name, value, days = 30, path = '/') {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    const expires = `expires=${date.toUTCString()}`;
    document.cookie = `${name}=${encodeURIComponent(value)};${expires};path=${path};SameSite=Lax`;
}

/**
 * Get a cookie value by name
 * @param {string} name - Cookie name
 * @returns {string|null} - Cookie value or null if not found
 */
function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) {
            return decodeURIComponent(c.substring(nameEQ.length, c.length));
        }
    }
    return null;
}

/**
 * Delete a cookie by name
 * @param {string} name - Cookie name
 * @param {string} path - Cookie path (default: '/')
 */
function deleteCookie(name, path = '/') {
    document.cookie = `${name}=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=${path};`;
}

/**
 * Check if a cookie exists
 * @param {string} name - Cookie name
 * @returns {boolean} - True if cookie exists
 */
function hasCookie(name) {
    return getCookie(name) !== null;
}

/**
 * Set a cookie with JSON data
 * @param {string} name - Cookie name
 * @param {object} data - Data object to store
 * @param {number} days - Expiration days (default: 30)
 */
function setCookieJSON(name, data, days = 30) {
    try {
        const jsonString = JSON.stringify(data);
        setCookie(name, jsonString, days);
        return true;
    } catch (e) {
        console.error('Error setting cookie JSON:', e);
        return false;
    }
}

/**
 * Get a cookie value as JSON object
 * @param {string} name - Cookie name
 * @returns {object|null} - Parsed JSON object or null
 */
function getCookieJSON(name) {
    try {
        const cookieValue = getCookie(name);
        if (!cookieValue) return null;
        return JSON.parse(cookieValue);
    } catch (e) {
        console.error('Error parsing cookie JSON:', e);
        return null;
    }
}

/**
 * Save form data to cookies
 * @param {string} formId - Form ID
 * @param {number} days - Expiration days (default: 7)
 */
function saveFormToCookie(formId, days = 7) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const formData = new FormData(form);
    const data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    return setCookieJSON(`form_${formId}`, data, days);
}

/**
 * Load form data from cookies
 * @param {string} formId - Form ID
 * @returns {boolean} - True if data was loaded
 */
function loadFormFromCookie(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const data = getCookieJSON(`form_${formId}`);
    if (!data) return false;
    
    try {
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = data[key];
                // Trigger input event to update validation
                field.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
        return true;
    } catch (e) {
        console.error('Error loading form from cookie:', e);
        return false;
    }
}

/**
 * Clear form data from cookies
 * @param {string} formId - Form ID
 */
function clearFormCookie(formId) {
    deleteCookie(`form_${formId}`);
}

/**
 * Save team ID to cookie after successful registration
 * @param {string|number} teamId - Team ID
 * @param {number} days - Expiration days (default: 365)
 */
function saveTeamIdCookie(teamId, days = 365) {
    setCookie('mun_team_id', teamId.toString(), days);
}

/**
 * Get saved team ID from cookie
 * @returns {string|null} - Team ID or null
 */
function getTeamIdCookie() {
    return getCookie('mun_team_id');
}

/**
 * Save user preferences to cookies
 * @param {object} preferences - Preferences object
 * @param {number} days - Expiration days (default: 365)
 */
function saveUserPreferences(preferences, days = 365) {
    return setCookieJSON('mun_preferences', preferences, days);
}

/**
 * Get user preferences from cookies
 * @returns {object|null} - Preferences object or null
 */
function getUserPreferences() {
    return getCookieJSON('mun_preferences') || {};
}

/**
 * Set a session cookie (expires when browser closes)
 * @param {string} name - Cookie name
 * @param {string} value - Cookie value
 */
function setSessionCookie(name, value) {
    document.cookie = `${name}=${encodeURIComponent(value)};path=/;SameSite=Lax`;
}

/**
 * Get all cookies as an object
 * @returns {object} - Object with all cookies
 */
function getAllCookies() {
    const cookies = {};
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i].trim();
        if (c) {
            const eqPos = c.indexOf('=');
            if (eqPos > 0) {
                const name = c.substring(0, eqPos);
                const value = decodeURIComponent(c.substring(eqPos + 1));
                cookies[name] = value;
            }
        }
    }
    return cookies;
}

// Export functions for global access
window.setCookie = setCookie;
window.getCookie = getCookie;
window.deleteCookie = deleteCookie;
window.hasCookie = hasCookie;
window.setCookieJSON = setCookieJSON;
window.getCookieJSON = getCookieJSON;
window.saveFormToCookie = saveFormToCookie;
window.loadFormFromCookie = loadFormFromCookie;
window.clearFormCookie = clearFormCookie;
window.saveTeamIdCookie = saveTeamIdCookie;
window.getTeamIdCookie = getTeamIdCookie;
window.saveUserPreferences = saveUserPreferences;
window.getUserPreferences = getUserPreferences;
window.setSessionCookie = setSessionCookie;
window.getAllCookies = getAllCookies;

