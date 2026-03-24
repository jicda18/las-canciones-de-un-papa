<x-layouts::public :title="'Política de Privacidad'" :description="'Política de privacidad de Las Canciones de un Papá'">
    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb Navigation -->
            <x-breadcrumb :items="[
                ['label' => 'Inicio', 'href' => route('home')],
                ['label' => 'Política de Privacidad']
            ]" />

            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                    Política de Privacidad
                </h1>
                <p class="text-lg text-forest-500 dark:text-[#c5bfb5]">
                    Última actualización: {{ now()->format('d \d\e F \d\e Y') }}
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-invert max-w-none space-y-8 text-ink-900 dark:text-[#e0dcd5]">
                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">1. Introducción</h2>
                    <p>
                        CRUXYS MUSIC ("nosotros", "nuestro" o "la Compañía") opera el sitio web Las Canciones de un Papá. Esta página informa sobre nuestras políticas respecto a la recopilación, uso y divulgación de datos personales cuando utiliza nuestro Servicio, así como las opciones que tiene asociadas a esos datos.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">2. Información que Recopilamos</h2>
                    <p>Recopilamos varios tipos de información en conexión con los servicios que proporcionamos, incluyendo:</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Información de registro de usuario (correo electrónico, nombre)</li>
                        <li>Preferencias de contenido</li>
                        <li>Datos de navegación y uso del sitio</li>
                        <li>Cookies y tecnologías similares</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">3. Cómo Utilizamos su Información</h2>
                    <p>Utilizamos la información recopilada para:</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Proporcionar y mantener nuestro Servicio</li>
                        <li>Notificarle sobre cambios en nuestro Servicio</li>
                        <li>Permitirle participar en características interactivas del Servicio</li>
                        <li>Mejorar nuestro Servicio y desarrollar nuevas características</li>
                        <li>Monitorear el uso de nuestro Servicio</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">4. Seguridad de sus Datos</h2>
                    <p>
                        La seguridad de sus datos es importante para nosotros, pero recuerde que ningún método de transmisión por Internet o método de almacenamiento electrónico es 100% seguro. Aunque nos esforzamos por utilizar medios comercialmente aceptables para proteger sus datos personales, no podemos garantizar su seguridad absoluta.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">5. Cambios a esta Política de Privacidad</h2>
                    <p>
                        Podemos actualizar nuestra Política de Privacidad de vez en cuando. Se le notificará de cualquier cambio publicando la nueva Política de Privacidad en esta página y actualizando la fecha de "Última actualización" en la parte superior de esta Política de Privacidad.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">6. Contacto</h2>
                    <p>
                        Si tiene preguntas sobre esta Política de Privacidad, contáctenos a través de nuestras redes sociales: Instagram, TikTok o YouTube.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layouts::public>
