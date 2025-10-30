<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { Users, GraduationCap, BookOpen, TrendingUp } from "lucide-vue-next";

const props = defineProps({
    alumnos: Array,
    auth: Object,
});

const sidebarLinks = [
    { name: "Dashboard", route: "/dashboard", icon: GraduationCap },
    { name: "Gestión de Alumnos", route: "/alumnos", icon: Users },
];

// Estadísticas calculadas
const totalAlumnos = props.alumnos.length;
const alumnosPorCurso = props.alumnos.reduce((acc, alumno) => {
    acc[alumno.curso] = (acc[alumno.curso] || 0) + 1;
    return acc;
}, {});
const cursosActivos = Object.keys(alumnosPorCurso).length;
</script>

<template>
    <Head title="Dashboard" />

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
                                'bg-gray-800': $page.url === link.route,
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

            <!-- Main Content -->
            <main class="flex-1 ml-64 p-10">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-600 mt-1">
                        Bienvenido/a al Sistema de Gestión Estudiantil
                    </p>
                </div>

                <!-- Cards Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Card de Bienvenida -->
                    <div
                        class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-8 text-white"
                    >
                        <div class="flex items-center gap-4 mb-4">
                            <div
                                class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center"
                            >
                                <GraduationCap class="w-6 h-6" />
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">
                                    ¡Bienvenido/a!
                                </h2>
                                <p class="text-blue-100">
                                    {{ auth.user.name }}
                                </p>
                            </div>
                        </div>
                        <p class="text-blue-50 leading-relaxed">
                            Este es tu panel de control para gestionar toda la
                            información estudiantil. Desde aquí puedes acceder a
                            las diferentes funcionalidades del sistema y
                            mantener actualizado el registro de alumnos.
                        </p>
                        <div class="mt-6 pt-6 border-t border-blue-400">
                            <p class="text-sm text-blue-100">
                                Sistema de Gestión Estudiantil SDET+
                            </p>
                        </div>
                    </div>

                    <!-- Card de Estadísticas de Alumnos -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">
                                    Alumnos Registrados
                                </h2>
                                <p class="text-gray-600 text-sm">
                                    Estadísticas del sistema
                                </p>
                            </div>
                            <div
                                class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center"
                            >
                                <Users class="w-6 h-6 text-emerald-600" />
                            </div>
                        </div>

                        <!-- Número Total -->
                        <div class="mb-6">
                            <div class="text-5xl font-bold text-gray-800 mb-1">
                                {{ totalAlumnos }}
                            </div>
                            <p class="text-gray-600">Total de alumnos</p>
                        </div>

                        <!-- Detalles -->
                        <div class="space-y-3">
                            <div
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                            >
                                <div class="flex items-center gap-2">
                                    <BookOpen class="w-5 h-5 text-blue-500" />
                                    <span class="text-gray-700 font-medium"
                                        >Cursos Activos</span
                                    >
                                </div>
                                <span class="text-xl font-bold text-gray-800">
                                    {{ cursosActivos }}
                                </span>
                            </div>

                            <div
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                            >
                                <div class="flex items-center gap-2">
                                    <TrendingUp
                                        class="w-5 h-5 text-emerald-500"
                                    />
                                    <span class="text-gray-700 font-medium"
                                        >Promedio por Curso</span
                                    >
                                </div>
                                <span class="text-xl font-bold text-gray-800">
                                    {{
                                        cursosActivos > 0
                                            ? Math.round(
                                                  totalAlumnos / cursosActivos
                                              )
                                            : 0
                                    }}
                                </span>
                            </div>
                        </div>

                        <!-- Botón de Acción -->
                        <Link
                            href="/alumnos"
                            class="mt-6 w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2"
                        >
                            <Users class="w-5 h-5" />
                            Ver Todos los Alumnos
                        </Link>
                    </div>
                </div>

                <!-- Distribución por Cursos -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">
                        Distribución por Cursos
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div
                            v-for="(cantidad, curso) in alumnosPorCurso"
                            :key="curso"
                            class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-lg border border-gray-200 hover:shadow-md transition"
                        >
                            <div class="text-center">
                                <div class="text-3xl font-bold text-gray-800">
                                    {{ cantidad }}
                                </div>
                                <div class="text-gray-600 mt-1">
                                    Curso {{ curso }}°
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="totalAlumnos === 0"
                        class="text-center py-8 text-gray-500"
                    >
                        <Users class="w-12 h-12 mx-auto mb-3 text-gray-400" />
                        <p class="font-medium">
                            No hay alumnos registrados aún
                        </p>
                        <p class="text-sm mt-1">
                            Comienza agregando alumnos al sistema
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </AuthenticatedLayout>
</template>
