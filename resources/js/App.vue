<template>
    <div id="app">
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <router-link to="/" class="text-xl font-semibold text-gray-900">
                            LocalMind
                        </router-link>
                    </div>
                    <div class="flex items-center space-x-4">
                        <router-link
                            to="/"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                            active-class="text-gray-900 bg-gray-100"
                        >
                            Accueil
                        </router-link>
                        <router-link
                            to="/about"
                            class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors"
                            active-class="text-gray-900 bg-gray-100"
                        >
                            A propos
                        </router-link>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <router-view />
        </main>
    </div>
</template>

<script setup>
</script>
