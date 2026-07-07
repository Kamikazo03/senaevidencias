document.addEventListener("DOMContentLoaded", () => {

    const sidebar = document.getElementById("sidebar");
    const toggleButton = document.getElementById("toggleSidebar");

    // Restaurar el estado guardado
    const sidebarState = localStorage.getItem("sidebarState");

    if (sidebarState === "collapsed") {
        sidebar.classList.add("collapsed");
    }

    // Evento del botón
    toggleButton.addEventListener("click", () => {

        sidebar.classList.toggle("collapsed");

        // Guardar preferencia
        if (sidebar.classList.contains("collapsed")) {
            localStorage.setItem("sidebarState", "collapsed");
        } else {
            localStorage.setItem("sidebarState", "expanded");
        }

    });

});