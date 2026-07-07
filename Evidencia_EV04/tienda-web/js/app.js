// URL base de la API PHP
const API = "http://localhost/tienda-web/api/";

// Referencias al DOM
const cuerpoTabla = document.getElementById("cuerpoTabla");
const formProducto = document.getElementById("formProducto");
const mensaje = document.getElementById("mensaje");

// ─── VARIABLES GLOBALES ───────────────────────────

let productoEliminar = null;
const modalEliminar = new bootstrap.Modal(document.getElementById("modalEliminar"));

// ─── CARGAR PRODUCTOS (GET) ───────────────────────
async function cargarProductos() {
    try {
        const res = await fetch(API + "productos.php");
        const productos = await res.json();
        renderTabla(productos);
    }
    catch (error) {
        mostrarMensaje("Error al cargar los productos.", "error");
    }
}

// ─── CARGAR CATEGORIAS (GET) ───────────────────────
async function cargarCategorias() {
    try {
        const respuesta = await fetch(API + "categorias.php");
        const categorias = await respuesta.json();
        const select = document.getElementById("categoria");
        select.innerHTML = '<option value="">Seleccionar...</option>';
        categorias.forEach(categoria => {
            const option = document.createElement("option");
            option.value = categoria.id;
            option.textContent = categoria.nombre;
            select.appendChild(option);
        });
    } catch (error) {
        mostrarMensaje("Error al cargar las categorías.", "error");
    }
}

// ─── RENDERIZAR TABLA ────────────────────────────
function renderTabla(productos) {
    cuerpoTabla.innerHTML = "";
    if (productos.length === 0) {
        cuerpoTabla.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    No hay productos registrados.
                </td>
            </tr>
        `;
        return;
    }
    productos.forEach(p => {
        cuerpoTabla.innerHTML += `
        <tr>
            <td>${p.id}</td>
            <td>${p.nombre}</td>
            <td>${p.categoria ?? "—"}</td>
            <td>$${Number(p.precio).toLocaleString("es-CO")}</td>
            <td>${p.stock}</td>
            <td>
                <span class="${p.estado}">
                    ${p.estado}
                </span>
            </td>
            <td class="text-center">
                <div class="btn-group btn-group-sm" role="group">
                    <button
                        type="button"
                        class="btn btn-warning"
                        onclick="editarProducto(${p.id})"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Editar producto">
                        <i class="bi bi-pencil-square"></i>
                </button>
                <button
                    type="button"
                    class="btn btn-danger"
                    onclick="abrirModalEliminar(${p.id})"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Eliminar producto">
                    <i class="bi bi-trash-fill"></i>
                </button>
                </div>
            </td>
        </tr>
        `;
    });
    inicializarTooltips();
}

// ─── GUARDAR / ACTUALIZAR (POST / PUT) ───────────
formProducto.addEventListener("submit", async (e) => {
    e.preventDefault();
    const id = document.getElementById("productoId").value;
    const datos = {
        nombre: document.getElementById("nombre").value.trim(),
        categoria_id: document.getElementById("categoria").value,
        precio: document.getElementById("precio").value,
        stock: document.getElementById("stock").value,
        estado: document.getElementById("estado").value
    };
    if (!datos.nombre) {
        mostrarMensaje("El nombre es obligatorio.", "error");
        return;
    }
    if (!datos.categoria_id) {
        mostrarMensaje("Seleccione una categoría.", "error");
        return;
    }
    try {
        const url = API + "productos.php" + (id ? "?id=" + id : "");
        const method = id ? "PUT" : "POST";
        if (id) {
            datos.id = id;
        }
        const res = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(datos)
        });
        const resultado = await res.json();
        if (resultado.ok) {
            mostrarMensaje(resultado.mensaje);
            formProducto.reset();
            document.getElementById("productoId").value = "";
            document.getElementById("tituloForm").innerHTML = `
                <i class="bi bi-plus-circle"></i>
                Agregar producto
            `;
            document.getElementById("nombre").focus();
            cargarProductos();
        }
    }
    catch (error) {
        mostrarMensaje(error.message, "error");
    }
});

// ─── EDITAR producto — cargar datos en el form ───
async function editarProducto(id) {
    const res = await fetch(API + "productos.php?id=" + id);
    const producto = await res.json();
    document.getElementById("productoId").value = producto.id;
    document.getElementById("nombre").value = producto.nombre;
    document.getElementById("categoria").value = producto.categoria_id;
    document.getElementById("precio").value = producto.precio;
    document.getElementById("stock").value = producto.stock;
    document.getElementById("estado").value = producto.estado;
    document.getElementById("tituloForm").innerHTML = `
        <i class="bi bi-pencil-square"></i>
        Editar producto
    `;
    document.getElementById("nombre").focus();
    document.getElementById("formulario").scrollIntoView({behavior: "smooth"});
}

// ─── ABRIR MODAL ELIMINAR ────────────────────────

function abrirModalEliminar(id){productoEliminar = id;modalEliminar.show();}

// ─── ELIMINAR producto con confirmación ──────────

async function confirmarEliminar(){
    if(!productoEliminar) return;
    try{
        const res = await fetch(
            API + "productos.php?id=" + productoEliminar,
            {
                method:"DELETE"
            }
        );
        const resultado = await res.json();
        if(resultado.ok){
            mostrarMensaje(resultado.mensaje);
            cargarProductos();
        }
    }
    catch(error){
        mostrarMensaje(error.message,"error");
    }
    modalEliminar.hide();
    productoEliminar = null;
}

// ─── CANCELAR edición ────────────────────────────
document.getElementById("btnCancelar").addEventListener("click", () => {
    formProducto.reset();
    document.getElementById("productoId").value = "";
    document.getElementById("tituloForm").innerHTML = `
        <i class="bi bi-plus-circle"></i>
        Agregar producto
    `;
    document.getElementById("nombre").focus();
});

// ─── Mensaje de feedback al usuario ──────────────
function mostrarMensaje(texto, tipo = "ok"){
    const clase = tipo === "ok"
        ? "alert-success"
        : "alert-danger";
    const icono = tipo === "ok"
        ? "bi-check-circle-fill"
        : "bi-exclamation-triangle-fill";
    mensaje.innerHTML = `
    <div class="alert ${clase}
                        alert-dismissible
                        fade show
                        shadow-sm"
         role="alert">
        <i class="bi ${icono} me-2"></i>
        ${texto}
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
    `;
    setTimeout(()=>{
        mensaje.innerHTML="";
    },4000);
}

// ─── TOOLTIPS BOOTSTRAP ───────────────────────────

function inicializarTooltips() {const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(elemento => {new bootstrap.Tooltip(elemento);});}

    // ─── Iniciar al cargar la página ─────────────────
document.getElementById("btnConfirmarEliminar").addEventListener("click", confirmarEliminar);
document.addEventListener("DOMContentLoaded", () => {cargarCategorias();cargarProductos();inicializarTooltips();});