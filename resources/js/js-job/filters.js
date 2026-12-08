/* ==========================================
   LÓGICA DE FILTROS - MÓDULO ES6
   ========================================== */

import { appState, DOM, utils } from './app.js';
import { renderJobs, updateResultsCount } from './jobs.js';



// ==========================================
// APLICAR TODOS LOS FILTROS
// ==========================================
export function applyFilters() {
    let jobs = [...appState.allJobs];

    if (appState.activeFilters.search) {
        const searchTerm = appState.activeFilters.search.toLowerCase();
        jobs = jobs.filter(job =>
            job.titulo.toLowerCase().includes(searchTerm) ||
            job.empresa.toLowerCase().includes(searchTerm) ||
            job.descripcion.toLowerCase().includes(searchTerm) ||
            job.ubicacion.toLowerCase().includes(searchTerm)
        );
    }

    if (appState.activeFilters.location) {
    jobs = jobs.filter(job => {
        const departamento = String(job.departamento || "").toLowerCase();
        const filtro = String(appState.activeFilters.location).toLowerCase();
        return departamento === filtro;
    });
}

    // if (appState.activeFilters.fecha) {
    //     jobs = filterByDate(jobs, appState.activeFilters.fecha);
    // }




    // FILTRO: TIPO DE EMPLEO (Jornada)
    if (appState.activeFilters.tipo) {
        const filterVal = appState.activeFilters.tipo.toLowerCase();
        jobs = jobs.filter(job => {
            // Buscamos en detalles.jornada
            const jobJornada = String(job.detalles?.jornada || "").toLowerCase();
            return jobJornada === filterVal;
        });
    }

    // FILTRO: MODALIDAD
    if (appState.activeFilters.modalidades.length > 0) {
        // Tomamos el primer valor (ya que es un select)
        const filterVal = appState.activeFilters.modalidades[0].toLowerCase();
        jobs = jobs.filter(job => {
            // Buscamos en detalles.modalidad
            const jobModalidad = String(job.detalles?.modalidad || "").toLowerCase();
            return jobModalidad === filterVal;
        });
    }


            // Filtro de Categorías
    // Filtro de Categorías / Áreas
    if (appState.activeFilters.categorias.length > 0) {
        jobs = jobs.filter(job => {
            // Usamos job.area porque en tu JSON detalles.categoria es null
            const areaJob = job.area;
            return appState.activeFilters.categorias.includes(areaJob);
        });
    }

    // Filtro de Modalidades
    if (appState.activeFilters.modalidades.length > 0) {
        jobs = jobs.filter(job => {
            const modalidadJob = job.detalles?.modalidad;
            return appState.activeFilters.modalidades.includes(modalidadJob);
        });
    }

    jobs = sortJobs(jobs, appState.sortBy);

    appState.filteredJobs = jobs;
    appState.currentPage = 0;

    updateResultsCount();
    renderJobs();



}

// ==========================================
// FILTRAR POR FECHA DESACTIVADO
// ==========================================

//CODIGO DESACTIVADO
function filterByDate(jobs, filterType) {
    const now = new Date();

    return jobs.filter(job => {
        const publishDate = new Date(job.fecha_publicacion);
        const diffDays = Math.floor((now - publishDate) / (1000 * 60 * 60 * 24));

        switch(filterType) {
            case 'urgente':
                return job.urgente === true;
            case 'ayer':
                return diffDays <= 1;
            case '3dias':
                return diffDays <= 3;
            case 'semana':
                return diffDays <= 7;
            case '15dias':
                return diffDays <= 15;
            case 'mes':
                return diffDays <= 30;
            default:
                return true;
        }
    });
}

// ==========================================
// ORDENAR OFERTAS DESACTIVADO
// ==========================================

//CODIGO DESACTIVADO
function sortJobs(jobs, sortType) {
    const jobsCopy = [...jobs];

    switch(sortType) {
        case 'fecha':
            return jobsCopy.sort((a, b) =>
                new Date(b.fecha_publicacion) - new Date(a.fecha_publicacion)
            );

        case 'salario':
            return jobsCopy.sort((a, b) => {
                const getSalaryValue = (sal) => {
                    if (sal.includes('convenir')) return 0;
                    const match = sal.match(/[\d,]+/);
                    return match ? parseFloat(match[0].replace(',', '')) : 0;
                };
                return getSalaryValue(b.salario) - getSalaryValue(a.salario);
            });

        case 'relevancia':
        default:
            return jobsCopy.sort((a, b) => {
                const scoreA = (a.urgente ? 4 : 0) + (a.nuevo ? 2 : 0) + (a.destacado ? 1 : 0);
                const scoreB = (b.urgente ? 4 : 0) + (b.nuevo ? 2 : 0) + (b.destacado ? 1 : 0);
                return scoreB - scoreA;
            });
    }
}

// ==========================================
// FUNCIÓN PARA INICIALIZAR EVENT LISTENERS
// ==========================================
function initializeFilterEventListeners() {

    // ==========================================
    // NUEVOS DROPDOWNS (DENTRO DE LA FUNCIÓN)
    // ==========================================

    // Filtro: Ubicación (dropdown)
    const filterUbicacion = document.getElementById('filterUbicacion');
    if (filterUbicacion) {
        filterUbicacion.addEventListener('change', (e) => {
            appState.activeFilters.location = e.target.value;
            applyFilters();
        });
    } else {
    }

    // Filtro: Área (dropdown)
    const filterArea = document.getElementById('filterArea');
    if (filterArea) {
        filterArea.addEventListener('change', (e) => {
            appState.activeFilters.categorias = e.target.value ? [e.target.value] : [];
            applyFilters();
        });
    } else {
    }

    // Filtro: Tipo de empleo (dropdown)
    const filterTipo = document.getElementById('filterTipo');
    if (filterTipo) {
        filterTipo.addEventListener('change', (e) => {
            appState.activeFilters.tipo = e.target.value;
            applyFilters();
        });
    } else {
    }

    // Filtro: Modalidad (dropdown)
    const filterModalidad = document.getElementById('filterModalidad');
    if (filterModalidad) {
        filterModalidad.addEventListener('change', (e) => {
            appState.activeFilters.modalidades = e.target.value ? [e.target.value] : [];
            applyFilters();
        });
    } else {
    }

    // ==========================================
    // BÚSQUEDA Y ORDENAMIENTO (DESACTIVADO)
    // ==========================================

    // Búsqueda con debounce (si existe)
    if (DOM.mainSearch) {
        const debouncedSearch = utils.debounce(() => {
            appState.activeFilters.search = DOM.mainSearch.value.trim();
            applyFilters();
        }, 300);
        DOM.mainSearch.addEventListener('input', debouncedSearch);
    }

    // Botón de búsqueda (si existe)
    if (DOM.searchBtn) {
        DOM.searchBtn.addEventListener('click', () => {
            appState.activeFilters.search = DOM.mainSearch.value.trim();
            appState.activeFilters.location = DOM.locationFilter.value;
            applyFilters();
        });
    }

    // Filtro de ubicación (si existe)
    if (DOM.locationFilter) {
        DOM.locationFilter.addEventListener('change', () => {
            appState.activeFilters.location = DOM.locationFilter.value;
            applyFilters();
        });
    }

    // Ordenamiento
    if (DOM.sortBy) {
        DOM.sortBy.addEventListener('change', (e) => {
            appState.sortBy = e.target.value;
            applyFilters();
        });
    }




    // ==========================================
    // BOTÓN BORRAR TODO - INCLUYE NUEVOS DROPDOWNS
    // ==========================================
    if (DOM.clearFilters) {
        DOM.clearFilters.addEventListener('click', () => {
            // Resetear campos de búsqueda antiguos (si existen)
            if (DOM.mainSearch) DOM.mainSearch.value = '';
            if (DOM.locationFilter) DOM.locationFilter.value = '';

            // Resetear radios de fecha
            document.querySelectorAll('input[name="fecha"]').forEach(radio => {
                radio.checked = false;
            });

            // Resetear checkboxes de categoría
            document.querySelectorAll('input[name="categoria"]').forEach(checkbox => {
                checkbox.checked = false;
            });

            // Resetear checkboxes de modalidad
            document.querySelectorAll('input[name="modalidad"]').forEach(checkbox => {
                checkbox.checked = false;
            });

            // ✅ RESETEAR NUEVOS DROPDOWNS
            if (filterUbicacion) {
                filterUbicacion.value = '';
            }
            if (filterArea) {
                filterArea.value = '';
            }
            if (filterTipo) {
                filterTipo.value = '';
            }
            if (filterModalidad) {
                filterModalidad.value = '';
            }

            // Resetear ordenamiento
            if (DOM.sortBy) DOM.sortBy.value = 'relevancia';

            // Resetear estado de filtros
            appState.activeFilters = {
                search: '',
                location: '',
                fecha: '',
                categorias: [],
                modalidades: [],
                tipo: ''
            };
            appState.sortBy = 'relevancia';

            // Aplicar filtros (mostrará todas las ofertas)
            applyFilters();
        });
    } else {
    }
}

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    // Verificar que existan los inputs de filtros
    setTimeout(() => {
        const fechaInputs = document.querySelectorAll('input[name="fecha"]');
        const categoriaInputs = document.querySelectorAll('input[name="categoria"]');
        const modalidadInputs = document.querySelectorAll('input[name="modalidad"]');
    }, 500);

    // Inicializar event listeners DESPUÉS de que el DOM esté listo
    initializeFilterEventListeners();
});
