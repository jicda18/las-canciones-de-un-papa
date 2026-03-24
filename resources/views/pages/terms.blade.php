<x-layouts::public :title="'Términos y Condiciones'" :description="'Términos y condiciones de Las Canciones de un Papá'">
    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb Navigation -->
            <x-breadcrumb :items="[
                ['label' => 'Inicio', 'href' => route('home')],
                ['label' => 'Términos y Condiciones']
            ]" />

            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                    Términos y Condiciones
                </h1>
                <p class="text-lg text-forest-500 dark:text-[#c5bfb5]">
                    Última actualización: {{ now()->format('d \d\e F \d\e Y') }}
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-invert max-w-none space-y-8 text-ink-900 dark:text-[#e0dcd5]">
                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">1. Aceptación de los Términos</h2>
                    <p>
                        Al acceder y utilizar Las Canciones de un Papá (el "Sitio" o "Servicio"), usted acepta estar vinculado por estos Términos y Condiciones. Si no está de acuerdo con alguna parte de estos términos, le pedimos que no utilice este Servicio.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">2. Licencia de Uso</h2>
                    <p>
                        CRUXYS MUSIC le concede una licencia limitada, no exclusiva e intransferible para acceder y utilizar el Sitio. Está permitido descargar materiales (una página por vez) exclusivamente para su uso personal. Está prohibido:
                    </p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Modificar o copiar los materiales</li>
                        <li>Usar los materiales con fines comerciales o cualquier fin público</li>
                        <li>Intentar descompilar o hacer ingeniería inversa</li>
                        <li>Transferir los materiales a otra persona</li>
                        <li>Violar las leyes de derechos de autor</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">3. Renuncia de Responsabilidad</h2>
                    <p>
                        Los materiales en el Sitio se proporcionan "tal cual". CRUXYS MUSIC no hace garantías, expresas o implícitas, y rechaza específicamente todas las otras garantías incluyendo, sin limitación, las garantías implícitas de comerciabilidad, idoneidad para un propósito particular y no infracción.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">4. Limitaciones de Responsabilidad</h2>
                    <p>
                        En ningún caso CRUXYS MUSIC o sus proveedores serán responsables por daños (incluyendo, sin limitación, daños por pérdida de datos o ganancias) incluso si se ha sido notificado de la posibilidad de tales daños.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">5. Precisión de los Materiales</h2>
                    <p>
                        Los materiales que aparecen en el Sitio de CRUXYS MUSIC podrían incluir errores técnicos, tipográficos u otros. CRUXYS MUSIC no garantiza que ninguno de los materiales en su Sitio sea preciso, completo o actual.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">6. Revisiones y Cambios</h2>
                    <p>
                        CRUXYS MUSIC puede revisar estos términos y condiciones en su Sitio en cualquier momento sin previo aviso. Al utilizar este Sitio, usted está de acuerdo en estar vinculado por la versión actual de estos términos y condiciones.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">7. Ley y Jurisdicción</h2>
                    <p>
                        Estos Términos y Condiciones se rigen por las leyes aplicables, y usted se somete irrevocablemente a la jurisdicción exclusiva de los tribunales ubicados en esa ubicación.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">8. Contacto</h2>
                    <p>
                        Si tiene preguntas sobre estos Términos y Condiciones, contáctenos a través de nuestras redes sociales: Instagram, TikTok o YouTube.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layouts::public>
