<x-layouts::public :title="'Canciones'" :description="'Todas nuestras canciones en un solo lugar, cada una una historia que contar.'">
    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16 space-y-4">
                <h1 class="text-4xl md:text-5xl font-bold text-brand-700 dark:text-[#f0ede9]">
                    Todas las Canciones
                </h1>
                <p class="text-lg text-forest-500 dark:text-[#d0ccc5] max-w-2xl mx-auto">
                    Descubre todas nuestras canciones ordenadas por fecha. Cada tema es una experiencia única.
                </p>
            </div>

            <!-- Livewire Component -->
            <livewire:tracks-list />
        </div>
    </section>
</x-layouts::public>
