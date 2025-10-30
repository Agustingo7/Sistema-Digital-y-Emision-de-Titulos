<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";
import Swal from "sweetalert2";
import {
    Users,
    Plus,
    Edit3,
    Trash,
    Search,
    GraduationCap,
} from "lucide-vue-next";

const props = defineProps({
    alumnos: Array,
    filtros: Object,
});

const alumnos = ref([...props.alumnos]);

// Filtros reactivos
const filtros = ref({
    buscar: props.filtros.buscar || "",
    curso: props.filtros.curso || "",
});

// Sidebar
const sidebarLinks = [
    { name: "Dashboard", route: "/dashboard", icon: GraduationCap },
    { name: "Gestión de Alumnos", route: "/alumnos", icon: Users },
];

// Formulario reactivo
const form = useForm({
    id: null,
    dni: "",
    apellido: "",
    nombre: "",
    curso: "",
    fecha_ingreso: "",
    carrera: "",
    email: "",
});

// Modo: crear / editar
const modo = ref("crear");

// Filtrar resultados (busqueda + curso)
const filtrar = () => {
    router.get("/alumnos", filtros.value, {
        preserveState: true,
        replace: true,
        only: ["alumnos"], // solo recarga la tabla
    });
};

// Modal crear alumno
const abrirModalCrear = () => {
    modo.value = "crear";
    form.reset();

    // Limpiar inputs del modal
    setTimeout(() => {
        [
            "dni",
            "apellido",
            "nombre",
            "curso",
            "fecha_ingreso",
            "carrera",
            "email",
        ].forEach((campo) => {
            const el = document.getElementById(campo);
            if (el) el.value = "";
        });
    }, 0);

    mostrarModal();
};

// Modal editar alumno
const abrirModalEditar = (alumno) => {
    modo.value = "editar";
    Object.assign(form, alumno);
    mostrarModal();
};

// Mostrar modal (SweetAlert)
const mostrarModal = () => {
    Swal.fire({
        width: "400px",
        title: modo.value === "crear" ? "Agregar Alumno" : "Editar Alumno",
        html: `
        <div class='flex flex-col gap-2 text-left text-sm'>
          <input id='dni' class='swal2-input !w-72 !h-8 !text-sm' placeholder='DNI'>
          <input id='apellido' class='swal2-input !w-72 !h-8 !text-sm' placeholder='Apellido'>
          <input id='nombre' class='swal2-input !w-72 !h-8 !text-sm' placeholder='Nombre'>
          <input id='curso' class='swal2-input !w-72 !h-8 !text-sm' placeholder='Curso'>
          <input id='fecha_ingreso' type='date' class='swal2-input !w-72 !h-8 !text-sm'>
          <input id='carrera' class='swal2-input !w-72 !h-8 !text-sm' placeholder='Carrera'>
          <input id='email' class='swal2-input !w-72 !h-8 !text-sm' placeholder='Correo electrónico'>
        </div>
      `,
        showCancelButton: true,
        confirmButtonText: modo.value === "crear" ? "Guardar" : "Actualizar",
        cancelButtonText: "Cancelar",
        didOpen: () => {
            // Llenar inputs con datos existentes
            [
                "dni",
                "apellido",
                "nombre",
                "curso",
                "fecha_ingreso",
                "carrera",
                "email",
            ].forEach((campo) => {
                const el = document.getElementById(campo);
                if (el && form[campo]) el.value = form[campo];
            });
        },
        preConfirm: () => {
            [
                "dni",
                "apellido",
                "nombre",
                "curso",
                "fecha_ingreso",
                "carrera",
                "email",
            ].forEach((campo) => {
                form[campo] = document.getElementById(campo).value;
            });

            // Validaciones
            if (
                !form.dni ||
                !form.apellido ||
                !form.nombre ||
                !form.curso ||
                !form.fecha_ingreso ||
                !form.carrera
            ) {
                Swal.showValidationMessage(
                    "⚠️ Todos los campos son obligatorios"
                );
                return false;
            }
            if (form.dni.length !== 8) {
                Swal.showValidationMessage(
                    "⚠️ El DNI debe tener exactamente 8 caracteres"
                );
                return false;
            }
        },
    }).then((r) => {
        if (r.isConfirmed) {
            modo.value === "crear" ? guardarAlumno() : actualizarAlumno();
        }
    });
};

// Guardar alumno
const guardarAlumno = () => {
    form.post("/alumnos", {
        onSuccess: (page) => {
            // ✅ agrega el alumno al final de la tabla
            alumnos.value.push({ ...form, id: page.props.alumnos.at(-1).id });
            form.reset();
            Swal.fire({
                icon: "success",
                title: "Alumno agregado",
                timer: 2000,
                showConfirmButton: false,
            });
        },
        onError: (errors) => {
            Swal.fire({
                icon: "error",
                title: "Error al guardar",
                text: Object.values(errors).join(", "),
            });
        },
    });
};

// Actualizar alumno
const actualizarAlumno = () => {
    form.put(`/alumnos/${form.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            const index = alumnos.value.findIndex((a) => a.id === form.id);
            if (index !== -1) alumnos.value[index] = { ...form };
            Swal.fire({
                icon: "success",
                title: "Alumno actualizado",
                timer: 2000,
                showConfirmButton: false,
            });
        },
    });
};

// Eliminar alumno
const eliminarAlumno = (alumno) => {
    Swal.fire({
        title: "¿Estás seguro?",
        text: `Se eliminará a ${alumno.nombre} ${alumno.apellido}`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/alumnos/${alumno.id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    alumnos.value = alumnos.value.filter(
                        (a) => a.id !== alumno.id
                    );
                    Swal.fire({
                        icon: "success",
                        title: "Alumno eliminado",
                        timer: 2000,
                        showConfirmButton: false,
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
                    <div
                        class="flex items-center justify-center h-20 border-b border-gray-700"
                    >
                        <h1
                            class="text-xl font-semibold tracking-wide text-white"
                        >
                            SDET<span class="text-blue-400">+</span>
                        </h1>
                    </div>

                    <nav class="p-5 space-y-2">
                        <Link
                            v-for="link in sidebarLinks"
                            :key="link.name"
                            :href="link.route"
                            class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-gray-700 transition"
                            :class="{
                                'bg-gray-800': $page.url.startsWith(link.route),
                            }"
                        >
                            <component
                                :is="link.icon"
                                class="w-5 h-5 text-blue-400"
                            />
                            <span class="text-sm font-medium">{{
                                link.name
                            }}</span>
                        </Link>
                    </nav>
                </div>
            </aside>

            <!-- Main -->
            <main class="flex-1 ml-64 p-10">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Gestión de Alumnos
                    </h2>
                    <button
                        @click="abrirModalCrear"
                        class="flex items-center gap-2 bg-emerald-500 text-white px-4 py-2 rounded-lg hover:bg-emerald-600 transition"
                    >
                        <Plus class="w-5 h-5" />
                        <span>Agregar Alumno</span>
                    </button>
                </div>

                <!-- Filtros -->
                <div class="flex gap-3 mb-5">
                    <input
                        v-model="filtros.buscar"
                        @keyup.enter="filtrar"
                        type="text"
                        placeholder="Buscar por nombre o DNI..."
                        class="border rounded-lg px-3 py-2 text-sm w-64"
                    />
                    <input
                        v-model="filtros.curso"
                        @keyup.enter="filtrar"
                        type="number"
                        placeholder="Curso"
                        class="border rounded-lg px-3 py-2 text-sm w-28"
                    />
                    <button
                        @click="filtrar"
                        class="flex items-center gap-2 bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600"
                    >
                        <Search class="w-4 h-4" />
                        <span>Buscar</span>
                    </button>
                </div>

                <!-- Tabla -->
                <div class="bg-white rounded-xl shadow p-6">
                    <table class="min-w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    DNI
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    Apellido
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    Nombre
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    Curso
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    Fecha Ingreso
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700"
                                >
                                    Carrera
                                </th>
                                <th
                                    class="p-3 text-sm font-semibold text-gray-700 text-center"
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="alumno in alumnos"
                                :key="alumno.id"
                                class="border-b hover:bg-gray-50 transition"
                            >
                                <td class="p-3 text-gray-700">
                                    {{ alumno.dni }}
                                </td>
                                <td class="p-3 text-gray-700">
                                    {{ alumno.apellido }}
                                </td>
                                <td class="p-3 text-gray-700">
                                    {{ alumno.nombre }}
                                </td>
                                <td class="p-3 text-gray-700">
                                    {{ alumno.curso }}
                                </td>
                                <td class="p-3 text-gray-700">
                                    {{ alumno.fecha_ingreso }}
                                </td>
                                <td class="p-3 text-gray-700">
                                    {{ alumno.carrera }}
                                </td>
                                <td
                                    class="p-3 text-center flex justify-center gap-2"
                                >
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
