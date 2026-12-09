const prendas = [
    {
        id: 1,
        nombre: "Camiseta básica",
        imagen: "img/camiseta.svg",
        descripcion: "Camiseta de algodón de manga corta y corte recto.",
        tallas: ["S", "M", "L", "XL"],
        disponibilidad: ["Zafra;SI", "Badajoz;SI", "Mérida;NO", "Sevilla;SI"],
    },
    {
        id: 2,
        nombre: "Vaqueros slim",
        imagen: "img/vaqueros.svg",
        descripcion: "Pantalón vaquero de corte ajustado con cinco bolsillos.",
        tallas: ["38", "40", "42", "44"],
        disponibilidad: ["Zafra;NO", "Badajoz;SI", "Mérida;SI", "Cáceres;NO", "Sevilla;SI"],
    },
    {
        id: 3,
        nombre: "Vestido de verano",
        imagen: "img/vestido.svg",
        descripcion: "Vestido ligero y vaporoso, ideal para los días de calor.",
        tallas: ["XS", "S", "M"],
        disponibilidad: ["Zafra;SI", "Badajoz;NO", "Mérida;NO"],
    },
    {
        id: 4,
        nombre: "Sudadera con capucha",
        imagen: "img/sudadera.svg",
        descripcion: "Sudadera de felpa con capucha y bolsillo canguro.",
        tallas: ["S", "M", "L", "XL", "XXL"],
        disponibilidad: ["Zafra;SI", "Badajoz;SI", "Mérida;SI", "Cáceres;SI"],
    },
    {
        id: 5,
        nombre: "Gorra deportiva",
        imagen: "img/gorra.svg",
        descripcion: "Gorra ajustable con visera curva y cierre trasero.",
        tallas: ["M", "L"],
        disponibilidad: ["Zafra;NO", "Badajoz;NO", "Mérida;NO", "Cáceres;NO", "Sevilla;SI"],
    },
];

prendas.forEach(function (prenda) {
    let template = document.querySelector("#plantilla-miniatura");
    const clon = template.content.cloneNode(true);

    clon.querySelector("img").src = prenda.imagen;
    clon.querySelector("img").alt = prenda.mombre;
    clon.querySelector(".prenda").dataset.id = prenda.id;

    document.querySelector("#catalogo").append(clon);
});

function seleccionarPrenda(imagen) {
    document.querySelector("#detalle").innerHTML = "";
    const prendasSeleccionadas = document.querySelector("#catalogo .prenda.seleccionada");

    if (prendasSeleccionadas == null) {
        imagen.classList.add("seleccionada");
    } else {
        prendasSeleccionadas.classList.remove("seleccionada");
    }

    /* const arrayPrendas = document.querySelectorAll("#catalogo .prenda");
    for (const prenda of arrayPrendas) {
        prenda.classList.remove("seleccionada");
    }
    imagen.classList.add("seleccionada"); */

    const id = imagen.dataset.id;

    const datosPrenda = prendas.find((elemento) => elemento.id == id);

    document.querySelector("#detalle").classList.remove("oculto");

    const template = document.querySelector("#plantilla-detalle");
    const clon = template.content.cloneNode(true);

    clon.querySelector("h2").textContent = datosPrenda.nombre;
    clon.querySelector(".descripcion").textContent = datosPrenda.descripcion;

    for (const talla of datosPrenda.tallas) {
        const cuadrado = document.createElement("span");
        cuadrado.classList.add("talla");
        cuadrado.textContent = talla;
        clon.querySelector(".tallas").append(cuadrado);
    }

    for (const registro of datosPrenda.disponibilidad) {
        const [ciudad, disponible] = registro.split(";");

        const etiqueta = document.createElement("span");
        etiqueta.classList.add("localidad");
        etiqueta.textContent = ciudad;
        if (disponible == "NO") {
            etiqueta.classList.add("agotada");
        }

        const losSi = datosPrenda.disponibilidad.filter((registro) => registro.split(";")[1] == "SI");
        const tamañoSi = losSi.length;
        clon.querySelector(
            ".resumen"
        ).textContent = `Disponible en ${tamañoSi} de ${datosPrenda.disponibilidad.length}`;

        clon.querySelector(".localidades").append(etiqueta);
    }

    document.querySelector("#detalle").append(clon);
}
