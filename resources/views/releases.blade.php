<x-layouts::public :title="'Lanzamientos'" :description="'Descubre todos nuestros lanzamientos, cada una una historia musical única.'">
    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16 space-y-4">
                <h1 class="text-4xl md:text-5xl font-bold text-brand-700 dark:text-[#f0ede9]">
                    Todos los Lanzamientos
                </h1>
                <p class="text-lg text-forest-500 dark:text-[#d0ccc5] max-w-2xl mx-auto">
                    Explora nuestra colección completa de álbumes y singles, cada uno una aventura musical única.
                </p>
            </div>

            <!-- Livewire Component -->
            <livewire:releases-list />
        </div>
    </section>
</x-layouts::public>
