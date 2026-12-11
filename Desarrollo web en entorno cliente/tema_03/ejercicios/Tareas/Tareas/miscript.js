const dias = ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"];

const tareas = [
    "Entregar práctica de DOM;Revisar apuntes de módulos",
    "Preparar el examen de DWEC;Subir ejercicios a GitHub; Ordenar la carpeta de proyectos",
    "Instalar extensión de VS Code;Repasar formularios y validación",
    "Repasar eventos y delegación;Practicar con plantillas HTML;Actualizar el README del proyecto",
    "Hacer un simulacro de examen;Repasar Map y Set",
    "Corregir errores del simulacro;Limpiar código comentado",
];

function cargarSemana() {
    const hoy = new Date();

    for (let i = 0; i < 7; i++) {
        const diaSemana = hoy.getDay();
        const numDia = hoy.getDate();

        const template = document.querySelector("#templateDia");
        const clon = template.content.cloneNode(true);

        clon.querySelector(".nombre-dia").textContent = dias[diaSemana];
        clon.querySelector(".numero-dia").textContent = numDia;
        clon.querySelector(".dia").dataset.id = i;
        document.querySelector(".semana").append(clon);

        hoy.setDate(hoy.getDate() + 1);
    }
}

function seleccionarDia(cuadradoDia) {
    const id = cuadradoDia.dataset.id;
    const avisoDia = document.querySelector("#aviso-dia");
    const template = document.querySelector("#templateTarea");
    const listaTareas = document.querySelector("#listaTareas");

    avisoDia.classList.add("oculto");
    listaTareas.textContent = "";

    const anteriorSeleccionado = document.querySelector(".hoy");
    if (anteriorSeleccionado) {
        anteriorSeleccionado.classList.remove("hoy");
    }
    cuadradoDia.classList.add("hoy");

    if (tareas[id] == undefined) {
        avisoDia.classList.remove("oculto");
        return;
    }

    const tareasSeleccionadas = tareas[id].split(";");
    for (const tareaActual of tareasSeleccionadas) {
        //* tareaActual es cada tarea individual
        const clon = template.content.cloneNode(true);
        clon.querySelector(".nombre").textContent = tareaActual;
        listaTareas.append(clon);
    }
}

function cambiarPrioridad(btnPrioridad) {
    const nuevaPrioridad = prompt("Introduce la prioridad (ALTA, BAJA o MEDIA");

    if (!nuevaPrioridad) {
        alert("NO has introducido ninguna prioridad.");
        return;
    }
    btnPrioridad.classList.remove("alta", "media", "baja");
    btnPrioridad.classList.add(nuevaPrioridad.toLowerCase());
    btnPrioridad.textContent = nuevaPrioridad.toUpperCase();
}

function completar(btnCompletar) {
    btnCompletar.closest(".tarea").classList.add("completada");
    btnCompletar.textContent = "Completada";
}

cargarSemana();
