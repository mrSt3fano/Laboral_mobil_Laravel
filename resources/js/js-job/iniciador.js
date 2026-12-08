import {appState,setupProfileDropdown,obtener} from './app'
import { applyFilters } from './filters.js';
import { renderJobs,setupJobsEventListeners } from './jobs.js';

// ==========================================
// INICIA LA IMPORTACION DEL JSON Y RELLENA DATOS
// ==========================================

export function aaa (){



document.addEventListener('DOMContentLoaded', async () => {
    //llamar al JSON
        await obtener();


    // Inicializar ofertas filtradas
    appState.filteredJobs = [...appState.allJobs];

    //llamada a filtros
    applyFilters();

    //codigo de gemini que configura los eventos de los trabajos
    setupJobsEventListeners();

    // Configurar dropdown de perfil
    setupProfileDropdown();



    if (appState.allJobs.length > 0) {
        renderJobs();
    }
});

}
