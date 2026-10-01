/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — AUTHENTICATION & LOGIN HELPERS
 * ==========================================================================
 */

window.setCredentials = function (user, pass) {
    const emailInput = document.getElementById('email_input');
    const passwordInput = document.getElementById('password_input');

    if (emailInput) emailInput.value = user;
    if (passwordInput) passwordInput.value = pass;
};
