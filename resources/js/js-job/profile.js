/* ==========================================
   GESTIÓN DE PERFIL Y SECCIONES
   ==========================================
   Maneja:
   - Secciones de perfil (Postulaciones, Favoritos, etc.)
   - Mostrar/ocultar secciones
   - Renderizado de contenido
   ========================================== */

// ==========================================
// MOSTRAR SECCIÓN DE POSTULACIONES
// ==========================================

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    // Actualizar contadores en el menú de perfil
    updateProfileCounters();
});



// Exponer función globalmente para uso en HTML inline
window.removeFavorite = removeFavorite;

document.addEventListener('DOMContentLoaded', () => {
    updateProfileCounters();
});
