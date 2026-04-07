// AL CREAR UNA TAREA LA MARCA COMO COMPLETADA AUNQUE NO HAYAS SELECCIONADO EL CHECKBOX
// CAMBIA COMO SE VE LA PAG PORQ ESE COLOR VIOLETA ES HORRIBLE
const API_URL = "http://localhost:8000/api/tasks.php";

// Elementos del DOM
const taskForm = document.getElementById("task-form");
const taskId = document.getElementById("task-id");
const titleInput = document.getElementById("title");
const descriptionInput = document.getElementById("description");
const completedInput = document.getElementById("completed");
const submitBtn = document.getElementById("submit-btn");
const cancelBtn = document.getElementById("cancel-btn");
const formTitle = document.getElementById("form-title");
const tasksList = document.getElementById("tasks-list");
const taskCount = document.getElementById("task-count");
const notification = document.getElementById("notification");

// Cargar tareas al iniciar
document.addEventListener("DOMContentLoaded", loadTasks);
// Variables de estado
let allTasks = [];
let currentFilter = "all";

const filterButtons = document.querySelectorAll(".filter-btn");
// Funciones Principales:

// Cargar todas las tareas
async function loadTasks() {
  try {
    const response = await fetch(API_URL);
    const result = await response.json();

    if (result.success) {
      allTasks = result.data;
      renderTasksWithFilter();
    } else {
      showNotification("Error al cargar tareas", "error");
    }
  } catch (error) {
    console.error("Error:", error);
    showNotification("Error de conexión con la API", "error");
    tasksList.innerHTML =
      '<div class="empty-state"> No se pudo conectar con el servidor</div>';
  }
}

// Renderizar tareas en el HTML
function renderTasks(tasks) {
  if (tasks.length === 0) {
    tasksList.innerHTML =
      '<div class="empty-state">📭 No hay tareas. ¡Crea una nueva!</div>';
    return;
  }

  tasksList.innerHTML = tasks
    .map(
      (task) => `
        <div class="task-item ${task.completed == 1 ? "completed" : ""}" data-id="${task.id}">
            <div class="task-header">
                <h3 class="task-title">${escapeHtml(task.title)}</h3>
                <span class="task-badge ${task.completed == 1 ? "badge-completed" : "badge-pending"}">
                    ${task.completed == 1 ? "Completada" : "Pendiente"}
                </span>
            </div>
            ${task.description ? `<p class="task-description">${escapeHtml(task.description)}</p>` : ""}
            <div class="task-meta">
                <span>📅 ${formatDate(task.created_at)}</span>
                <div class="task-actions">
                    <button class="btn btn-edit" onclick="editTask(${task.id})">Editar</button>
                    <button class="btn btn-danger" onclick="deleteTask(${task.id})">Eliminar</button>
                </div>
            </div>
        </div>
    `,
    )
    .join("");
}

// Crear o actualizar tarea
taskForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const taskData = {
    title: titleInput.value.trim(),
    description: descriptionInput.value.trim(),
    completed: completedInput.checked,
  };

  const id = taskId.value;
  const isEdit = !!id;

  try {
    const response = await fetch(API_URL + (isEdit ? `?id=${id}` : ""), {
      method: isEdit ? "PUT" : "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(taskData),
    });

    const result = await response.json();

    if (result.success) {
      showNotification(
        isEdit ? " Tarea actualizada" : " Tarea creada",
        "success",
      );
      resetForm();
      loadTasks();
    } else {
      showNotification("❌ " + result.message, "error");
    }
  } catch (error) {
    console.error("Error:", error);
    showNotification("Error de conexión", "error");
  }
});

// Editar tarea
async function editTask(id) {
  try {
    const response = await fetch(API_URL + `?id=${id}`);
    const result = await response.json();

    if (result.success) {
      const task = result.data;
      taskId.value = task.id;
      titleInput.value = task.title;
      descriptionInput.value = task.description || "";
      completedInput.checked = task.completed == 1;

      formTitle.textContent = "Editar Tarea";
      submitBtn.textContent = "Actualizar Tarea";
      cancelBtn.style.display = "inline-block";

      // Scroll al formulario
      document
        .querySelector(".form-section")
        .scrollIntoView({ behavior: "smooth" });
    } else {
      showNotification("Error al cargar la tarea", "error");
    }
  } catch (error) {
    console.error("Error:", error);
    showNotification("Error de conexión", "error");
  }
}

// Eliminar tarea
async function deleteTask(id) {
  if (!confirm("¿Estás seguro de que deseas eliminar esta tarea?")) {
    return;
  }

  try {
    const response = await fetch(API_URL + `?id=${id}`, {
      method: "DELETE",
    });

    const result = await response.json();

    if (result.success) {
      showNotification(" Tarea eliminada", "success");
      loadTasks();
    } else {
      showNotification("❌ " + result.message, "error");
    }
  } catch (error) {
    console.error("Error:", error);
    showNotification("Error de conexión", "error");
  }
}

// Cancelar edición
cancelBtn.addEventListener("click", resetForm);

filterButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    // Remover clase active de todos los botones
    filterButtons.forEach((b) => b.classList.remove("active"));

    // Agregar clase active al botón clickeado
    btn.classList.add("active");

    // Actualizar filtro actual
    currentFilter = btn.getAttribute("data-filter");

    // Re-renderizar tareas con el nuevo filtro
    renderTasksWithFilter();
  });
});

// Funciones de Filtrado:
// Filtrar tareas según el estado seleccionado
function filterTasks(tasks, filter) {
  if (filter === "all") {
    return tasks;
  } else if (filter === "pending") {
    return tasks.filter((task) => task.completed == 0);
  } else if (filter === "completed") {
    return tasks.filter((task) => task.completed == 1);
  }
  return tasks;
}

// Actualizar vista de tareas con filtro aplicado
function renderTasksWithFilter() {
  const filteredTasks = filterTasks(allTasks, currentFilter);
  renderTasks(filteredTasks);

  // Actualizar contador con el total filtrado
  updateTaskCount(filteredTasks.length);
}

// Funciones auxiliares:

// Resetear formulario
function resetForm() {
  taskForm.reset();
  taskId.value = "";
  formTitle.textContent = "Nueva Tarea";
  submitBtn.textContent = "Crear Tarea";
  cancelBtn.style.display = "none";
}

// Actualizar contador de tareas
function updateTaskCount(count) {
  taskCount.textContent = `${count} tarea${count !== 1 ? "s" : ""}`;
}

// Mostrar notificación
function showNotification(message, type = "info") {
  notification.textContent = message;
  notification.className = `notification ${type} show`;

  setTimeout(() => {
    notification.classList.remove("show");
  }, 3000);
}

// Escapar HTML para prevenir XSS
function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

// Formatear fecha
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("es-ES", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}
