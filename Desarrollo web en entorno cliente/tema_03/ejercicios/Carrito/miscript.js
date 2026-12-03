const productos = [
    { id: 101, nombre: "Portátil Gaming", precio: 999 },
    { id: 102, nombre: "Teclado Mecánico", precio: 89.9 },
    { id: 103, nombre: "Ratón Inalámbrico", precio: 24.5 },
    { id: 104, nombre: "Monitor 27''", precio: 299 },
    { id: 105, nombre: "Webcam HD", precio: 59.95 },
];

// Estado del carrito: id del producto -> { producto, cantidad }
const carrito = new Map();

function anadirAlCarrito(boton) {
    const id = boton.dataset.id;
    const producto = productos.find((p) => p.id == id);

    if (carrito.has(id)) {
        carrito.get(id).cantidad++;
    } else {
        carrito.set(id, { ...producto, cantidad: 1 });
    }

    document.querySelector("#carrito").classList.remove("oculto");
    renderizarCarrito();
}

function borrar(boton) {
    const id = boton.dataset.id;
    const producto = productos.find((p) => (p.id = id));

    if (carrito.has(id)) {
        if (carrito.get(id).cantidad > 1) {
            carrito.get(id).cantidad--;
        } else {
            carrito.delete(id);
        }
    }
    renderizarCarrito();
}

function crearLineaCarrito(id, { producto, cantidad }) {}

function renderizarCarrito() {
    document.querySelector("#lineas-carrito").innerHTML = "";

    for (const [id, linea] of carrito) {
        const template = document.querySelector("#lineaCarrito");
        const clon = template.content.cloneNode(true);
        clon.querySelector(".nombre").textContent = linea.nombre;
        clon.querySelector(".cantidad").textContent = linea.cantidad;
        clon.querySelector(".precio").textContent = linea.precio;
        clon.querySelector(".button").dataset.id = linea.id;

        document.querySelector("#lineas-carrito").append(clon);
    }

    if (carrito.size == 0) {
        document.querySelector("#carrito").classList.add("oculto");
    }
}

productos.forEach(function (producto) {
    let template = document.querySelector("#template-producto");
    const clon = template.content.cloneNode(true);

    clon.querySelector(".nombre").textContent = producto.nombre;
    clon.querySelector(".precio").textContent = producto.precio.toFixed(2) + " €";
    clon.querySelector(".btn-comprar").dataset.id = producto.id;

    document.querySelector("#productos").append(clon);
});
