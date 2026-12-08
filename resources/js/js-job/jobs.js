/* ==========================================
   RENDERIZADO DE OFERTAS LABORALES
   ==========================================
   Maneja la visualización de ofertas:
   - Renderizar tarjetas
   - Expandir/colapsar detalles
   - Paginación (cargar más)
   - Acciones: Guardar/Aplicar
   ========================================== */

// ==========================================
// RENDERIZAR OFERTAS
// ==========================================
import { appState, DOM, APP_CONFIG, userActions, obtener } from "./app";
import { renderJobSidebar } from "./jobs-info.js";

export function renderJobs() {
    const startIdx = 0;
    const endIdx = (appState.currentPage + 1) * APP_CONFIG.itemsPerPage;
    const jobsToShow = appState.filteredJobs.slice(startIdx, endIdx);

    // Si no hay resultados
    if (appState.filteredJobs.length === 0) {
        DOM.jobsList.innerHTML = '';
        DOM.noResults.style.display = 'block';
        DOM.loadMoreBtn.style.display = 'none';
        return;
    }

    DOM.noResults.style.display = 'none';

    // Generar HTML de las ofertas
    DOM.jobsList.innerHTML = jobsToShow.map(job => createJobCard(job)).join('');//imprime cada oferta en cada card

    // Mostrar/ocultar botón "Cargar más"
    if (endIdx >= appState.filteredJobs.length) {
        DOM.loadMoreBtn.style.display = 'none';
    } else {
        DOM.loadMoreBtn.style.display = 'block';
    }

    // Agregar event listeners a las tarjetas
    attachJobCardEvents();
}

//

export function updateResultsCount() {
    const count = appState.filteredJobs.length;
    const text = count === 1
        ? '1 oferta encontrada'
        : `${count.toLocaleString('es-PE')} ofertas encontradas`;

    DOM.resultsCount.textContent = text;
}
//



// ==========================================
// CREAR HTML DE TARJETA DE OFERTA
// ==========================================
function createJobCard(job) {
    const isFavorite = userActions.isFavorite(job.id);
    const hasApplied = userActions.hasApplied(job.id);

    return `
        <article class="job-card" data-job-id="${job.id}">
            ${createJobBadges(job)}

            <div class="job-main">
                <div class="job-info">
                    <h3 class="job-title">${job.titulo}</h3>
                    <p class="job-company">${job.departamento}</p>
                    <p class="job-company">${job.ubicacion}</p>
                    <div class="job-meta">
                        <span class="meta-item">${job.detalles?.categoria || 'General'}</span>
                    </div>
                    <div class="job-tags">
                        <span class="job-tag">${job.detalles?.jornada || 'General'}</span>
                        <span class="job-tag">${job.detalles?.modalidad || 'General'}</span>

                    </div>
                </div>
            </div>

            <div class="job-details" style="display: none;">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${job.descripcion || 'General'}</p>
                </div>

                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${job.requisitos}
                    </ul>
                </div>



                <div class="job-actions" style="display: flex; gap: 1rem; margin-top: 1rem;">

                </div>
            </div>
        </article>
    `;
}

// ==========================================
// CREAR BADGES DE OFERTA CÓDIGO DESACTIVADO
// ==========================================

//CODIGO DESACTIVADO
export function createJobBadges(job) {
    const badges = [];

    if (job.urgente) badges.push('<span class="badge urgente">URGENTE</span>');
    if (job.nuevo) badges.push('<span class="badge nuevo">NUEVO</span>');
    if (job.destacado) badges.push('<span class="badge destacado">DESTACADO</span>');

    return badges.length > 0
        ? `<div class="job-badges">${badges.join('')}</div>`
        : '';
}

// ==========================================
// AGREGAR EVENT LISTENERS A TARJETAS
// ==========================================
export function attachJobCardEvents() {
    // Click en tarjeta para expandir/colapsar detalles
    document.querySelectorAll('.job-card').forEach(card => {
        card.addEventListener('click', (e) => {
            // No expandir si se hizo click en un botón
            if (e.target.closest('.btn-save') || e.target.closest('.btn-apply')) {
                return;
            }

            toggleJobDetails(card);
        });
    });

    // Botones de guardar
    document.querySelectorAll('.btn-save').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            handleSaveJob(btn);
        });
    });

    // Botones de aplicar
    document.querySelectorAll('.btn-apply').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!btn.disabled) {
                handleApplyJob(btn);
            }
        });
    });


}







// ==========================================
// EXPANDIR/COLAPSAR DETALLES
// ==========================================
async function toggleJobDetails(card) {
    const details = card.querySelector('.job-details');
    const jobId = parseInt(card.dataset.jobId);
    await obtener();
    const job = appState.allJobs.find(j => j.id === jobId);//aqui obtiene los datos del JSON

    if (details.style.display === 'none') {
        // Colapsar otros detalles abiertos
        document.querySelectorAll('.job-details').forEach(d => {
           d.style.display = 'none';
        });
        document.querySelectorAll('.job-card').forEach(c => {
            c.style.background = 'white';
        });

        // Expandir este
        //details.style.display = 'block';
        //card.style.background = '#f9fafb';

        // ✅ ACTUALIZAR SIDEBAR CON INFO DE LA OFERTA
        if (job) {
            renderJobSidebar(job);
        }
    } else {
        details.style.display = 'none';
        card.style.background = 'white';

        // ✅ LIMPIAR SIDEBAR (volver a estado inicial)
        import('./jobs-info.js').then(module => {
            module.clearJobSidebar();
        });
    }
}


// ==========================================
// CERRAR MODAL DE APLICACIÓN
// ==========================================
export function closeApplyModal() {
    DOM.applyModal.classList.remove('active');
    document.body.style.overflow = 'auto';



    appState.selectedJob = null;
}



// 2. Crear una función para los eventos
export function setupJobsEventListeners() {
    // eventos del modal
    DOM.closeModal?.addEventListener('click', closeApplyModal);
    DOM.cancelApply?.addEventListener('click', closeApplyModal);
    DOM.modalOverlay?.addEventListener('click', closeApplyModal);

    // 🛡️ Botón Cargar Más (Antes estaba suelto y rompía el código)
    if (DOM.loadMoreBtn) {
        // Usamos onclick para asegurar que no se dupliquen listeners
        DOM.loadMoreBtn.onclick = () => {
            appState.currentPage++;
            renderJobs();
        };
    }


}

// Cerrar con tecla ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && DOM.applyModal.classList.contains('active')) {
        closeApplyModal();
    }
});



// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {

});
