const dias = ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"];

const tareas = [
    "Entregar práctica de DOM;Revisar apuntes de módulos",
    "Preparar el examen de DWEC;Subir ejercicios a GitHub; Ordenar la carpeta de proyectos",
    "Instalar extensión de VS Code;Repasar formularios y validación",
    "Repasar eventos y delegación;Practicar con plantillas HTML;Actualizar el README del proyecto",
    "Hacer un simulacro de examen;Repasar Map y Set",
    "Corregir errores del simulacro;Limpiar código comentado",
];

const template = document.querySelector("#templateDia");
const hoy = new Date();

for (let i = 0; i < 7; i++) {
    const fecha = new Date(hoy);
    fecha.setDate(hoy.getDate() + i);

    const clon = template.content.cloneNode(true);
    const elementoDia = clon.querySelector(".dia");

    elementoDia.dataset.id = i;
    clon.querySelector(".nombre-dia").textContent = dias[fecha.getDay()];
    clon.querySelector(".numero-dia").textContent = fecha.getDate();

    document.querySelector("#semana").append(clon);
}

function seleccionarDia(elemento) {
    const marcadoAnterior = document.querySelector("#semana .dia.hoy");
    if (marcadoAnterior) {
        marcadoAnterior.classList.remove("hoy");
    }

    elemento.classList.add("hoy");

    const indiceDia = elemento.dataset.id;
    const listaTareas = document.querySelector("#listaTareas");
    const avisoDia = document.querySelector("#aviso-dia");
    const templateTarea = document.querySelector("#templateTarea");

    listaTareas.innerHTML = "";

    const textoTareas = tareas[indiceDia];

    if (!textoTareas) {
        avisoDia.classList.remove("oculto");
        return;
    }

    avisoDia.classList.add("oculto");

    const listaItems = textoTareas.split(";");

    for (const nombreTarea of listaItems) {
        const tareaLimpia = nombreTarea.trim();
        if (!tareaLimpia) continue;

        const clon = templateTarea.content.cloneNode(true);
        clon.querySelector(".nombre").textContent = tareaLimpia;
        listaTareas.append(clon);
    }
}

function cambiarPrioridad(boton) {
    const entrada = prompt("Introduce la prioridad (ALTA, BAJA o MEDIA");

    if (entrada === null || entrada.trim() === "") {
        alert("NO has introducido ninguna prioridad.");
        return;
    }

    const prioridad = entrada.trim().toUpperCase();
    const prioridadesValidad = ["ALTA", "MEDIA", "BAJA"];

    if (!prioridadesValidad.includes(prioridad)) {
        alert("Pioridad no válida. Escribre ALTA, MEDIA o BAJA.");
        return;
    }

    boton.textContent = prioridad;
    boton.classList.remove("alta", "media", "baja");
    boton.classList.add(prioridad.toLowerCase());
}

function completar(boton) {
    const tarjetaTarea = boton.closest(".tarea");

    if (!tarjetaTarea) return;

    tarjetaTarea.classList.toggle("completada");
}
