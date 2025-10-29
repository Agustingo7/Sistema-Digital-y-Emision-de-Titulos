<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, usePage } from "@inertiajs/vue3";
import {
    BarChart3,
    FileText,
    Users,
    CheckCircle,
    Settings,
    LogOut,
} from "lucide-vue-next";

const user = usePage().props.auth.user;

const sidebarLinks = [
    { name: "Inicio", route: "/dashboard", icon: BarChart3 },
    { name: "Gestión de Alumnos", route: "/alumnos", icon: Users },
    { name: "Emisión de Títulos", route: "/titulos", icon: FileText },
    { name: "Validaciones", route: "/validaciones", icon: CheckCircle },
    { name: "Configuración", route: "/configuracion", icon: Settings },
];
</script>

<template>
    <Head title="Sistema Digital y Emisión de Títulos" />

    <AuthenticatedLayout>
        <div class="flex min-h-screen bg-gray-100">
            <!-- Sidebar -->
            <aside
                class="w-64 bg-[#1e293b] text-gray-100 flex flex-col justify-between fixed inset-y-0 left-0"
            >
                <!-- Logo -->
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

                    <!-- Navegación -->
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

                <!-- Perfil (abajo del sidebar) -->
                <div class="p-5 border-t border-gray-700">
                    <div class="flex items-center gap-3">
                        <div
                            class="bg-blue-500 text-white rounded-full w-9 h-9 flex items-center justify-center font-semibold"
                        >
                            {{ user.name.charAt(0).toUpperCase() }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold">{{ user.name }}</p>
                            <p class="text-xs text-gray-400">Perfil</p>
                        </div>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="text-gray-400 hover:text-red-400"
                        >
                            <LogOut class="w-5 h-5" />
                        </Link>
                    </div>
                </div>
            </aside>

            <!-- Contenido principal -->
            <main class="flex-1 ml-64 p-10">
                <!-- Tarjetas de acceso directo -->
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10"
                >
                    <Link
                        href="/titulos"
                        class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-between hover:shadow-lg transition group"
                    >
                        <div>
                            <h3
                                class="text-sm font-medium text-gray-500 group-hover:text-blue-500 transition"
                            >
                                Títulos Emitidos
                            </h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                128
                            </p>
                        </div>
                        <div class="p-3 rounded-full bg-blue-50 text-blue-700">
                            <FileText class="w-6 h-6" />
                        </div>
                    </Link>

                    <Link
                        href="/validaciones"
                        class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-between hover:shadow-lg transition group"
                    >
                        <div>
                            <h3
                                class="text-sm font-medium text-gray-500 group-hover:text-yellow-500 transition"
                            >
                                Solicitudes Pendientes
                            </h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                32
                            </p>
                        </div>
                        <div
                            class="p-3 rounded-full bg-yellow-50 text-yellow-700"
                        >
                            <BarChart3 class="w-6 h-6" />
                        </div>
                    </Link>

                    <Link
                        href="/alumnoz"
                        class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-between hover:shadow-lg transition group"
                    >
                        <div>
                            <h3
                                class="text-sm font-medium text-gray-500 group-hover:text-gray-800 transition"
                            >
                                Gestión de Alumnos
                            </h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                54
                            </p>
                        </div>
                        <div class="p-3 rounded-full bg-gray-100 text-gray-800">
                            <Users class="w-6 h-6" />
                        </div>
                    </Link>

                    <Link
                        href="/validaciones"
                        class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-between hover:shadow-lg transition group"
                    >
                        <div>
                            <h3
                                class="text-sm font-medium text-gray-500 group-hover:text-emerald-500 transition"
                            >
                                Títulos Validados
                            </h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                97
                            </p>
                        </div>
                        <div
                            class="p-3 rounded-full bg-emerald-50 text-emerald-700"
                        >
                            <CheckCircle class="w-6 h-6" />
                        </div>
                    </Link>
                </div>

                <!-- Descripción general -->
                <div
                    class="bg-white border border-gray-200 shadow-sm rounded-2xl p-6"
                >
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Bienvenido al Sistema Digital y Emisión de Títulos
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Desde este panel puede administrar alumnos, generar
                        títulos, validar documentos oficiales y gestionar todos
                        los procesos del sistema de forma ágil, segura y
                        centralizada.
                    </p>
                </div>
            </main>
        </div>
    </AuthenticatedLayout>
</template>
