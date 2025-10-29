<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue"; // ✅ para la reactividad local
import Swal from "sweetalert2";
import {
    BarChart3,
    FileText,
    Users,
    CheckCircle,
    Settings,
    Plus,
    Edit3,
    Trash,
} from "lucide-vue-next";

// Props desde Laravel
const props = defineProps({
    alumnos: Array,
});

// ✅ se usa ref para manipular la tabla local sin recargar
const alumnos = ref([...props.alumnos]);

const sidebarLinks = [
    { name: "Inicio", route: "/dashboard", icon: BarChart3 },
    { name: "Gestión de Alumnos", route: "/alumnos", icon: Users },
    { name: "Emisión de Títulos", route: "/titulos", icon: FileText },
    { name: "Validaciones", route: "/validaciones", icon: CheckCircle },
    { name: "Configuración", route: "/configuracion", icon: Settings },
];

const form = useForm({
    id: null,
    dni: "",
    apellido: "",
    nombre: "",
    curso: "",
    division: "",
    email: "",
});

let modo = "crear";

const abrirModalCrear = () => {
    modo = "crear";
    form.reset();
    mostrarModal();
};

const abrirModalEditar = (alumno) => {
    modo = "editar";
    Object.assign(form, alumno);
    mostrarModal();
};

const mostrarModal = () => {
    Swal.fire({
        width: "380px",
        title: modo === "crear" ? "Agregar Alumno" : "Editar Alumno",
        html: `
        <div class='flex flex-col gap-2 text-left text-sm'>
          <input id='dni' class='swal2-input !w-64 !h-8 !text-sm' placeholder='DNI'>
          <input id='apellido' class='swal2-input !w-64 !h-8 !text-sm' placeholder='Apellido'>
          <input id='nombre' class='swal2-input !w-64 !h-8 !text-sm' placeholder='Nombre'>
          <input id='curso' class='swal2-input !w-64 !h-8 !text-sm' placeholder='Curso'>
          <input id='division' class='swal2-input !w-64 !h-8 !text-sm' placeholder='División'>
          <input id='email' class='swal2-input !w-64 !h-8 !text-sm' placeholder='Correo electrónico'>
        </div>
      `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: modo === "crear" ? "Guardar" : "Actualizar",
        cancelButtonText: "Cancelar",
        didOpen: () => {
            document.getElementById("dni").value = form.dni;
            document.getElementById("apellido").value = form.apellido;
            document.getElementById("nombre").value = form.nombre;
            document.getElementById("curso").value = form.curso;
            document.getElementById("division").value = form.division;
            document.getElementById("email").value = form.email;
        },
        preConfirm: () => {
            form.dni = document.getElementById("dni").value;
            form.apellido = document.getElementById("apellido").value;
            form.nombre = document.getElementById("nombre").value;
            form.curso = document.getElementById("curso").value;
            form.division = document.getElementById("division").value;
            form.email = document.getElementById("email").value;

            if (
                !form.dni ||
                !form.apellido ||
                !form.nombre ||
                !form.curso ||
                !form.division ||
                !form.email
            ) {
                Swal.showValidationMessage("⚠️ Todos los campos son obligatorios");
                return false;
            }
        },
    }).then((result) => {
        if (result.isConfirmed) {
            if (modo === "crear") guardarAlumno();
            else actualizarAlumno();
        }
    });
};

const guardarAlumno = () => {
    form.post("/alumnos", {
        onSuccess: (page) => {
            // ✅ Agrega el nuevo alumno sin recargar
            const nuevo = page.props.flash?.alumno ?? null;
            if (nuevo) alumnos.value.push(nuevo);

            Swal.fire({
                icon: "success",
                title: "Alumno agregado",
                text: `${form.nombre} ${form.apellido} fue agregado correctamente.`,
                timer: 2000,
                showConfirmButton: false,
            });
        },
        onError: () => {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo guardar el alumno.",
            });
        },
    });
};

const actualizarAlumno = () => {
    form.put(`/alumnos/${form.id}`, {
        onSuccess: () => {
            // ✅ Actualiza en el array local
            const index = alumnos.value.findIndex((a) => a.id === form.id);
            if (index !== -1) alumnos.value[index] = { ...form };

            Swal.fire({
                icon: "success",
                title: "Alumno actualizado",
                text: `${form.nombre} ${form.apellido} fue actualizado correctamente.`,
                timer: 2000,
                showConfirmButton: false,
            });
        },
        onError: () => {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo actualizar el alumno.",
            });
        },
    });
};

// ✅ Eliminar alumno y quitarlo del array sin recargar
const eliminarAlumno = (alumno) => {
    Swal.fire({
        title: "¿Estás seguro?",
        text: `Se eliminará a ${alumno.nombre} ${alumno.apellido}`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#16a34a",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/alumnos/${alumno.id}`, {
                onSuccess: () => {
                    alumnos.value = alumnos.value.filter(
                        (a) => a.id !== alumno.id
                    ); // ✅ se actualiza la tabla automáticamente
                    Swal.fire({
                        icon: "success",
                        title: "Alumno eliminado",
                        text: `${alumno.nombre} ${alumno.apellido} fue eliminado correctamente.`,
                        timer: 2000,
                        showConfirmButton: false,
                    });
                },
                onError: () => {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo eliminar el alumno.",
                    });
                },
            });
        }
    });
};
</script>

<template>
    <Head title="Gestión de Alumnos" />

    <AuthenticatedLayout>
        <div class="flex min-h-screen bg-gray-100">
            <!-- Sidebar -->
            <aside
                class="w-64 bg-[#1e293b] text-gray-100 flex flex-col justify-between fixed inset-y-0 left-0"
            >
                <div>
                    <div class="flex items-center justify-center h-20 border-b border-gray-700">
                        <h1 class="text-xl font-semibold tracking-wide text-white">
                            SDET<span class="text-blue-400">+</span>
                        </h1>
                    </div>

                    <nav class="p-5 space-y-2">
                        <Link
                            v-for="link in sidebarLinks"
                            :key="link.name"
                            :href="link.route"
                            class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-gray-700 transition"
                            :class="{ 'bg-gray-800': $page.url.startsWith(link.route) }"
                        >
                            <component :is="link.icon" class="w-5 h-5 text-blue-400" />
                            <span class="text-sm font-medium">{{ link.name }}</span>
                        </Link>
                    </nav>
                </div>

                <div class="p-5 border-t border-gray-700">
                    <div class="flex items-center gap-3">
                        <div
                            class="bg-blue-500 text-white rounded-full w-9 h-9 flex items-center justify-center font-semibold"
                        >
                            A
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold">Agustín Godoy</p>
                            <p class="text-xs text-gray-400">Administrador</p>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Contenido principal -->
            <main class="flex-1 ml-64 p-10">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Gestión de Alumnos</h2>
                    <button
                        @click="abrirModalCrear"
                        class="flex items-center gap-2 bg-emerald-500 text-white px-4 py-2 rounded-lg hover:bg-emerald-600 transition"
                    >
                        <Plus class="w-5 h-5" />
                        <span>Agregar Alumno</span>
                    </button>
                </div>

                <!-- Tabla -->
                <div class="bg-white rounded-xl shadow p-6">
                    <table class="min-w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="p-3 text-sm font-semibold text-gray-700">DNI</th>
                                <th class="p-3 text-sm font-semibold text-gray-700">Apellido</th>
                                <th class="p-3 text-sm font-semibold text-gray-700">Nombre</th>
                                <th class="p-3 text-sm font-semibold text-gray-700">Curso</th>
                                <th class="p-3 text-sm font-semibold text-gray-700">División</th>
                                <th class="p-3 text-sm font-semibold text-gray-700">Correo</th>
                                <th class="p-3 text-sm font-semibold text-gray-700 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="alumno in alumnos"
                                :key="alumno.id"
                                class="border-b hover:bg-gray-50 transition"
                            >
                                <td class="p-3 text-gray-700">{{ alumno.dni }}</td>
                                <td class="p-3 text-gray-700">{{ alumno.apellido }}</td>
                                <td class="p-3 text-gray-700">{{ alumno.nombre }}</td>
                                <td class="p-3 text-gray-700">{{ alumno.curso }}</td>
                                <td class="p-3 text-gray-700">{{ alumno.division }}</td>
                                <td class="p-3 text-gray-700">{{ alumno.email }}</td>
                                <td class="p-3 text-center flex justify-center gap-2">
                                    <button
                                        @click="abrirModalEditar(alumno)"
                                        class="text-blue-500 hover:text-blue-700"
                                    >
                                        <Edit3 class="w-5 h-5 inline" />
                                    </button>
                                    <button
                                        @click="eliminarAlumno(alumno)"
                                        class="text-red-500 hover:text-red-700"
                                    >
                                        <Trash class="w-5 h-5 inline" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </AuthenticatedLayout>
</template>
