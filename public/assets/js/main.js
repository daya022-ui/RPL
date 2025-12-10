/**
 * SkillSync - Main JavaScript
 * Script utama untuk semua halaman
 */

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * DOM Ready
 */
function onReady(callback) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
}

/**
 * Query Selector
 */
const $ = (selector) => document.querySelector(selector);
const $$ = (selector) => document.querySelectorAll(selector);

/**
 * Add Event Listener
 */
const on = (element, event, callback) => {
    if (element) {
        element.addEventListener(event, callback);
    }
};

/**
 * Toggle Class
 */
const toggleClass = (element, className) => {
    if (element) {
        element.classList.toggle(className);
    }
};

/**
 * Add Class
 */
const addClass = (element, className) => {
    if (element) {
        element.classList.add(className);
    }
};

/**
 * Remove Class
 */
const removeClass = (element, className) => {
    if (element) {
        element.classList.remove(className);
    }
};

/**
 * Has Class
 */
const hasClass = (element, className) => {
    if (element) {
        return element.classList.contains(className);
    }
    return false;
};

/**
 * Show Element
 */
const show = (element) => {
    if (element) {
        element.style.display = 'block';
    }
};

/**
 * Hide Element
 */
const hide = (element) => {
    if (element) {
        element.style.display = 'none';
    }
};

/**
 * Get Element Value
 */
const getValue = (selector) => {
    const element = $(selector);
    return element ? element.value : '';
};

/**
 * Set Element Value
 */
const setValue = (selector, value) => {
    const element = $(selector);
    if (element) {
        element.value = value;
    }
};

/**
 * Get Element Text
 */
const getText = (selector) => {
    const element = $(selector);
    return element ? element.textContent : '';
};

/**
 * Set Element Text
 */
const setText = (selector, text) => {
    const element = $(selector);
    if (element) {
        element.textContent = text;
    }
};

/**
 * Get Element HTML
 */
const getHTML = (selector) => {
    const element = $(selector);
    return element ? element.innerHTML : '';
};

/**
 * Set Element HTML
 */
const setHTML = (selector, html) => {
    const element = $(selector);
    if (element) {
        element.innerHTML = html;
    }
};

// ============================================
// API CALLS
// ============================================

/**
 * Make API Request
 */
async function apiRequest(url, options = {}) {
    try {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        };

        const finalOptions = { ...defaultOptions, ...options };

        const response = await fetch(url, finalOptions);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        return { success: true, data };
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, error: error.message };
    }
}

/**
 * POST Request
 */
async function post(url, data) {
    return apiRequest(url, {
        method: 'POST',
        body: JSON.stringify(data)
    });
}

/**
 * GET Request
 */
async function get(url) {
    return apiRequest(url, {
        method: 'GET'
    });
}

/**
 * PUT Request
 */
async function put(url, data) {
    return apiRequest(url, {
        method: 'PUT',
        body: JSON.stringify(data)
    });
}

/**
 * DELETE Request
 */
async function deleteRequest(url) {
    return apiRequest(url, {
        method: 'DELETE'
    });
}

// ============================================
// NOTIFICATIONS
// ============================================

/**
 * Show Notification
 */
function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} animate-slideDown`;
    notification.innerHTML = `
        <i class="fas fa-${getNotificationIcon(type)}"></i>
        <span>${message}</span>
        <button class="alert-close">
            <i class="fas fa-times"></i>
        </button>
    `;

    // Add to body
    document.body.insertBefore(notification, document.body.firstChild);

    // Close button
    notification.querySelector('.alert-close').addEventListener('click', () => {
        removeNotification(notification);
    });

    // Auto remove
    if (duration > 0) {
        setTimeout(() => {
            removeNotification(notification);
        }, duration);
    }

    return notification;
}

/**
 * Remove Notification
 */
function removeNotification(element) {
    element.style.animation = 'fadeOut 0.3s ease forwards';
    setTimeout(() => element.remove(), 300);
}

/**
 * Get Notification Icon
 */
function getNotificationIcon(type) {
    const icons = {
        'success': 'check-circle',
        'danger': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

// ============================================
// MODALS
// ============================================

/**
 * Open Modal
 */
function openModal(modalId) {
    const modal = $(`#${modalId}`);
    if (modal) {
        addClass(modal, 'active');
    }
}

/**
 * Close Modal
 */
function closeModal(modalId) {
    const modal = $(`#${modalId}`);
    if (modal) {
        removeClass(modal, 'active');
    }
}

/**
 * Toggle Modal
 */
function toggleModal(modalId) {
    const modal = $(`#${modalId}`);
    if (modal) {
        toggleClass(modal, 'active');
    }
}

// ============================================
// FORMS
// ============================================

/**
 * Validate Email
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Validate Password
 */
function validatePassword(password) {
    return password && password.length >= 8;
}

/**
 * Clear Form
 */
function clearForm(formId) {
    const form = $(`#${formId}`);
    if (form) {
        form.reset();
    }
}

/**
 * Get Form Data
 */
function getFormData(formId) {
    const form = $(`#${formId}`);
    if (!form) return null;

    const formData = new FormData(form);
    const data = {};

    for (const [key, value] of formData) {
        if (data[key]) {
            // Handle multiple values
            if (!Array.isArray(data[key])) {
                data[key] = [data[key]];
            }
            data[key].push(value);
        } else {
            data[key] = value;
        }
    }

    return data;
}

/**
 * Set Form Data
 */
function setFormData(formId, data) {
    const form = $(`#${formId}`);
    if (!form) return;

    for (const [key, value] of Object.entries(data)) {
        const input = form.querySelector(`[name="${key}"]`);
        if (input) {
            input.value = value;
        }
    }
}

/**
 * Validate Form
 */
function validateForm(formId) {
    const form = $(`#${formId}`);
    if (!form) return false;

    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            showFieldError(input, 'This field is required');
            isValid = false;
        }
    });

    return isValid;
}

/**
 * Show Field Error
 */
function showFieldError(input, message) {
    const group = input.closest('.form-group');
    if (!group) return;

    // Remove existing error
    const existingError = group.querySelector('.form-error');
    if (existingError) {
        existingError.remove();
    }

    // Add error class
    input.classList.add('error');

    // Add error message
    const error = document.createElement('div');
    error.className = 'form-error';
    error.textContent = message;
    group.appendChild(error);
}

/**
 * Clear Field Error
 */
function clearFieldError(input) {
    const group = input.closest('.form-group');
    if (!group) return;

    input.classList.remove('error');
    const error = group.querySelector('.form-error');
    if (error) {
        error.remove();
    }
}

// ============================================
// SIDEBAR
// ============================================

/**
 * Toggle Sidebar
 */
function toggleSidebar() {
    const sidebar = $('.dashboard-sidebar');
    if (sidebar) {
        toggleClass(sidebar, 'active');
    }
}

/**
 * Close Sidebar
 */
function closeSidebar() {
    const sidebar = $('.dashboard-sidebar');
    if (sidebar) {
        removeClass(sidebar, 'active');
    }
}

// ============================================
// DROPDOWNS
// ============================================

/**
 * Toggle Dropdown
 */
function toggleDropdown(dropdownSelector) {
    const dropdown = $(dropdownSelector);
    if (dropdown) {
        toggleClass(dropdown, 'active');
    }
}

/**
 * Close All Dropdowns
 */
function closeAllDropdowns() {
    $$('.dropdown.active').forEach(dropdown => {
        removeClass(dropdown, 'active');
    });
}

// ============================================
// TABS

/**
 * Open Tab
 */
function openTab(event, tabName) {
    event.preventDefault();

    // Hide all tab content
    $$('.tab-content').forEach(content => {
        removeClass(content, 'active');
    });

    // Remove active from all tab links
    $$('.tab-link').forEach(link => {
        removeClass(link, 'active');
    });

    // Show specific tab
    const tabContent = $(`#${tabName}`);
    if (tabContent) {
        addClass(tabContent, 'active');
    }

    // Mark tab link as active
    if (event.target) {
        addClass(event.target, 'active');
    }
}

// ============================================
// INITIALIZATION
// ============================================

onReady(() => {
    // Close sidebar when clicking outside
    document.addEventListener('click', (e) => {
        const sidebar = $('.dashboard-sidebar');
        const toggle = $('.header-toggle');

        if (sidebar && toggle) {
            if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                closeSidebar();
            }
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) {
            closeAllDropdowns();
        }
    });

    // Clear form errors on input
    $$('input, textarea, select').forEach(input => {
        input.addEventListener('input', () => {
            clearFieldError(input);
        });
    });

    // Sidebar toggle
    const sidebarToggle = $('.header-toggle');
    if (sidebarToggle) {
        on(sidebarToggle, 'click', toggleSidebar);
    }

    // Dropdown toggles
    $$('.dropdown').forEach(dropdown => {
        const toggle = dropdown.querySelector('[data-toggle]');
        if (toggle) {
            on(toggle, 'click', (e) => {
                e.stopPropagation();
                toggleDropdown(`.dropdown`);
            });
        }
    });

    console.log('SkillSync initialized');
});

// ============================================
// EXPORTS
// ============================================

window.skillsync = {
    $,
    $$,
    on,
    toggleClass,
    addClass,
    removeClass,
    hasClass,
    show,
    hide,
    getValue,
    setValue,
    getText,
    setText,
    getHTML,
    setHTML,
    apiRequest,
    post,
    get,
    put,
    deleteRequest,
    showNotification,
    openModal,
    closeModal,
    toggleModal,
    validateEmail,
    validatePassword,
    clearForm,
    getFormData,
    setFormData,
    validateForm,
    showFieldError,
    clearFieldError,
    toggleSidebar,
    closeSidebar,
    toggleDropdown,
    closeAllDropdowns,
    openTab
};