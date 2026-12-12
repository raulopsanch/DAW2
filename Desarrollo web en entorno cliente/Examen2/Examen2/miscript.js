const propiedades = [
    {
        nombre: "Villa Mediterránea",
        descripcion: "Espectacular villa con vistas al mar, 4 habitaciones, piscina privada y jardín.",
        precio: 350000,
        ciudad: "Málaga",
        vendida: true,
        imagen: "https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=400&h=400&fit=crop",
    },
    {
        nombre: "Piso Centro Histórico",
        descripcion: "Amplio piso reformado en pleno centro, 3 habitaciones y terraza con vistas.",
        precio: 220000,
        ciudad: "Sevilla",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400&h=400&fit=crop",
    },
    {
        nombre: "Chalet Sierra Norte",
        descripcion: "Chalet independiente en la sierra, 5 habitaciones, chimenea y garaje doble.",
        precio: 410000,
        ciudad: "Madrid",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&h=400&fit=crop",
    },
    {
        nombre: "Apartamento Playa",
        descripcion: "Apartamento a 100 metros de la playa, 2 habitaciones, recién reformado.",
        precio: 185000,
        ciudad: "Valencia",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=400&h=400&fit=crop",
    },
    {
        nombre: "Ático Luminoso",
        descripcion: "Ático dúplex con terraza panorámica de 50m², 3 habitaciones y solarium.",
        precio: 295000,
        ciudad: "Barcelona",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=400&fit=crop",
    },
    {
        nombre: "Casa Rural Encanto",
        descripcion: "Casa rural restaurada con encanto, 4 habitaciones, huerto y bodega.",
        precio: 175000,
        ciudad: "Asturias",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=400&h=400&fit=crop",
    },
    {
        nombre: "Loft Industrial",
        descripcion: "Loft de diseño en antigua fábrica, espacios abiertos, techos altos de 5 metros.",
        precio: 260000,
        ciudad: "Bilbao",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=400&fit=crop",
    },
    {
        nombre: "Adosado Familiar",
        descripcion: "Adosado en urbanización con piscina comunitaria, 4 habitaciones y trastero.",
        precio: 230000,
        ciudad: "Zaragoza",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=400&h=400&fit=crop",
    },
    {
        nombre: "Mansión Colonial",
        descripcion: "Impresionante mansión de estilo colonial, 6 habitaciones, piscina y cancha de tenis.",
        precio: 520000,
        ciudad: "Marbella",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600573472550-8090b5e0745e?w=400&h=400&fit=crop",
    },
    {
        nombre: "Estudio Moderno",
        descripcion: "Estudio completamente equipado en zona universitaria, ideal como inversión.",
        precio: 95000,
        ciudad: "Granada",
        vendida: false,
        imagen: "https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=400&h=400&fit=crop",
    },
];
const nombresMeses = [
    "enero",
    "febrero",
    "marzo",
    "abril",
    "mayo",
    "junio",
    "julio",
    "agosto",
    "septiembre",
    "octubre",
    "noviembre",
    "diciembre",
];

function cargarGaleria() {
    document.querySelector("#galeria").innerHTML = "";
    const template = document.querySelector("#template-casa");

    propiedades.forEach((propiedad, indice) => {
        const clon = template.content.cloneNode(true);

        clon.querySelector("img").dataset.indice = indice;
        clon.querySelector("img").src = propiedad.imagen;
        clon.querySelector("img").alt = propiedad.ciudad;
        clon.querySelector(".casa-ciudad").textContent = propiedad.ciudad;
        clon.querySelector(".casa-precio").textContent = `${propiedad.precio} €`;

        if (propiedad.vendida) {
            clon.querySelector(".casa-img-container").classList.add("comprada");
        }

        document.querySelector("#galeria").append(clon);
    });
}

cargarGaleria();

function seleccionarCasa(imagen) {
    const id = imagen.dataset.indice;

    if (propiedades[id].vendida) {
        alert("Esta propiedad ya ha sido vendida");
        return;
    }

    const anteriorSeleccionada = document.querySelector("#galeria .seleccionada");
    if (anteriorSeleccionada) {
        anteriorSeleccionada.classList.remove("seleccionada");
    }
    imagen.classList.add("seleccionada");

    document.querySelector("#detalle").classList.remove("oculto");

    document.querySelector("#detalle-nombre").textContent = propiedades[id].nombre;
    document.querySelector("#detalle-descripcion").textContent = propiedades[id].descripcion;
    document.querySelector("#detalle-precio").textContent = `${propiedades[id].precio} €`;

    document.querySelector("#btn-comprar").dataset.id = id;
    calcularHipoteca();
}

function calcularHipoteca() {
    const id = document.querySelector("#btn-comprar").dataset.id;
    const dias = Number(document.querySelector("#input-dias").value);
    const precio = propiedades[id].precio;

    const anhos = dias / 365;
    const precioFinal = precio / anhos;

    const fechaFin = new Date();
    fechaFin.setDate(fechaFin.getDate() + dias);

    document.querySelector("#plazo-titulo").textContent = `Hipoteca a ${dias} días`;
    document.querySelector("#plazo-duracion").textContent = `${anhos.toFixed(0)} años`;
    document.querySelector("#plazo-precio-anual").textContent = `${precioFinal.toFixed(2)} €`;
    document.querySelector("#plazo-fin").textContent = fechaFin.toLocaleDateString("es-ES");
}

function comprarCasa(boton) {
    const id = boton.dataset.id;

    propiedades[id].vendida = true;

    cargarGaleria();

    document.querySelector("#detalle").classList.add("oculto");

    const inputDias = document.querySelector("#input-dias");
    const dias = Number(inputDias.value);

    const fechaFin = new Date();
    fechaFin.setDate(fechaFin.getDate() + dias);

    const mes = nombresMeses[fechaFin.getMonth()];
    const anho = fechaFin.getFullYear();

    inputDias.value = inputDias.defaultValue;

    alert(`¡Enhorabuena! La vivienda ha sido marcada como vendida. Acabarás de pagarla en ${mes} de ${anho}`);
}
