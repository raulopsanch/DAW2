const productos = [
    { id: 101, nombre: "Portátil Gaming", precio: 999 },
    { id: 102, nombre: "Teclado Mecánico", precio: 89.9 },
    { id: 103, nombre: "Ratón Inalámbrico", precio: 24.5 },
    { id: 104, nombre: "Monitor 27''", precio: 299 },
    { id: 105, nombre: "Webcam HD", precio: 59.95 },
];

// Estado del carrito: id del producto -> { producto, cantidad }
const carrito = new Map();

function crearTarjetaProducto(producto) {}

function anadirAlCarrito(boton) {
    const id = parseInt(boton.dataset.id);

    const producto = productos.find((p) => (p.id = id));

    document.querySelector("#carrito").classList.remove("oculto");
    document.querySelector("#lineas-carrio").innerHTML = `<p>${producto.nombre}</p>`;
}

function crearLineaCarrito(id, { producto, cantidad }) {}

function renderizarCarrito() {}

productos.forEach(function (producto) {
    let template = document.querySelector("#template-producto");
    const clon = template.content.cloneNode(true);

    clon.querySelector(".nombre").textContent = producto.nombre;
    clon.querySelector(".precio").textContent = producto.precio.toFixed(2) + " €";
    clon.querySelector(".btn-comprar").dataset.id = producto.id;

    document.querySelector("#productos").append(clon);
});
