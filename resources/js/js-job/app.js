/* ==========================================
   APLICACIÓN PRINCIPAL - JOB PORTAL
   ==========================================
   Archivo de inicialización y configuración global
   ========================================== */

// import { renderJobs,setupJobsEventListeners } from './jobs.js';
// import { applyFilters } from './filters.js';

// ==========================================
// CONFIGURACIÓN GLOBAL
// ==========================================
// import { jobsData } from '../js-data-job/jobs-sample';
import { aaa } from './iniciador.js'

export const APP_CONFIG = {
    itemsPerPage: 10,
    maxFileSize: 5 * 1024 * 1024, // 5MB
    acceptedMimeTypes: [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ],
    acceptedExtensions: ['.pdf', '.doc', '.docx']
};

export async function obtener() {
    try {
        const datos = await fetch('/axvbsdhe');
        const reales = await datos.json();

        appState.allJobs = reales;
        return reales;
    }
    catch (error) {
        // Error al extraer el JSON
    }

}


// ==========================================
// ESTADO GLOBAL DE LA APLICACIÓN
// ==========================================
export const appState = {
    allJobs: [],
    filteredJobs: [],
    currentPage: 0,
    activeFilters: {
        search: '',
        location: '',
        fecha: '',
        categorias: [],
        modalidades: []
    },
    sortBy: 'relevancia',
    selectedJob: null,
    favorites: JSON.parse(localStorage.getItem('favorites') || '[]'),
    applications: JSON.parse(localStorage.getItem('applications') || '[]')
};

// ==========================================
// ELEMENTOS DEL DOM
// ==========================================
export const DOM = {
    // Búsqueda
    mainSearch: document.getElementById('mainSearch'),
    locationFilter: document.getElementById('locationFilter'),
    searchBtn: document.getElementById('searchBtn'),

    // Filtros
    clearFilters: document.getElementById('clearFilters'),
    sortBy: document.getElementById('sortBy'),

    // Ofertas
    jobsList: document.getElementById('jobsList'),
    resultsCount: document.getElementById('resultsCount'),
    loadMoreBtn: document.getElementById('loadMoreJobs'),
    noResults: document.getElementById('noResults'),

    // Perfil
    profileBtn: document.getElementById('profileBtn'),
    profileDropdown: document.getElementById('profileDropdown'),
    profileMenu: document.getElementById('profileMenu'),
    notificationsBtn: document.getElementById('notificationsBtn'),
    logoutBtn: document.getElementById('logoutBtn'),

    // Modal
    applyModal: document.getElementById('applyModal'),
    modalOverlay: document.getElementById('modalOverlay'),
    closeModal: document.getElementById('closeModal'),
    cancelApply: document.getElementById('cancelApply'),
    submitApplication: document.getElementById('submitApplication'),
    applyJobInfo: document.getElementById('applyJobInfo'),


};

// ==========================================
// UTILIDADES
// ==========================================
export const utils = {
    // Formatear tamaño de archivo
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
    },

    // Debounce para búsqueda DESACTIVADO
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    // Mostrar mensaje
    showMessage(element, text, type = 'error') {
        element.textContent = text;
        element.className = `message ${type}`;

        if (type === 'success') {
            setTimeout(() => {
                element.style.display = 'none';
            }, 5000);
        }
    },

    // Mostrar notificación Toast
    showNotification(message, type = 'success') {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;

        // Iconos según tipo
        let icon = '';
        if (type === 'success') icon = '✅';
        else if (type === 'error') icon = '❌';
        else icon = 'ℹ️';

        toast.innerHTML = `
            <span class="toast-icon">${icon}</span>
            <span class="toast-message">${message}</span>
        `;

        container.appendChild(toast);

        // Auto-eliminar después de 5 segundos
        setTimeout(() => {
            toast.classList.add('hiding');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 5000);
    }
};

// ==========================================
// FAVORITOS Y POSTULACIONES
// ==========================================
export const userActions = {
    toggleFavorite(jobId) {
        const index = appState.favorites.indexOf(jobId);

        if (index > -1) {
            appState.favorites.splice(index, 1);
        } else {
            appState.favorites.push(jobId);
        }

        localStorage.setItem('favorites', JSON.stringify(appState.favorites));
        return index === -1; // Retorna true si se agregó
    },

    isFavorite(jobId) {
        return appState.favorites.includes(jobId);
    },

    addApplication(jobId, cvData) {
        const application = {
            jobId,
            fecha: new Date().toISOString(),
            cv: cvData
        };

        appState.applications.push(application);
        localStorage.setItem('applications', JSON.stringify(appState.applications));
    },

    hasApplied(jobId) {
        return appState.applications.some(app => app.jobId === jobId);
    }
};

// ==========================================
// TOGGLE DROPDOWN DE PERFIL
// ==========================================
export function setupProfileDropdown() {
    //escudo que dice gemini
    if (!DOM.profileBtn || !DOM.profileDropdown) {
        return;
    }

    DOM.profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        DOM.profileDropdown.classList.toggle('active');
    });

    // Cerrar al hacer click fuera
    document.addEventListener('click', (e) => {
        if (DOM.profileDropdown && !DOM.profileDropdown.contains(e.target)) {
            DOM.profileDropdown.classList.remove('active');
        }
    });

    // Manejar opciones del menú
    const profileLinks = DOM.profileMenu.querySelectorAll('[data-section]');
    profileLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const section = link.dataset.section;
            handleProfileSection(section);
            DOM.profileDropdown.classList.remove('active');
        });
    });
}

function handleProfileSection(section) {
    import('./profile.js').then(module => {
        switch (section) {
            case 'postulaciones':
                module.showApplicationsSection();
                break;
            case 'favoritos':
                module.showFavoritesSection();
                break;
            case 'alertas':
                module.showNotificationsSection();
                break;
            case 'cv':
                module.showCVSection();
                break;
            case 'configuracion':
                module.showSettingsSection();
                break;
        }
    });
}


// ==========================================
// LOGOUT
// ==========================================
DOM.logoutBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        // Aquí iría la lógica de logout
        // window.location.href = '/logout';
    }
});


aaa();
