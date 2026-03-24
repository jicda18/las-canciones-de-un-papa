<!-- Footer -->
<footer class="bg-brand-700! dark:bg-brand-950 text-white py-12 px-4 md:px-6 lg:px-8 mt-20">
    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <!-- Brand -->
            <div class="space-y-4 md:col-span-2">
                <h3 class="text-2xl font-bold text-[#E67E22]">Las Canciones de un Papá</h3>
                <p class="text-sm text-white/60">Música que celebra la familia y la paternidad.</p>
                <p class="text-xs text-white/50">Presentado por CRUXYS MUSIC</p>
            </div>

            <!-- Social Networks -->
            <div class="space-y-4">
                <h4 class="font-bold">Síguenos</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li>
                        <a href="https://www.instagram.com/lascancionesdeunpapa/" target="_blank" rel="noopener noreferrer" class="hover:text-[#E67E22] transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1 1 12.324 0 6.162 6.162 0 0 1-12.324 0zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm4.965-10.322a1.44 1.44 0 1 1 2.881.001 1.44 1.44 0 0 1-2.881-.001z"/></svg>
                            Instagram
                        </a>
                    </li>
                    <li>
                        <a href="https://www.tiktok.com/@lascancionesdeunpapa" target="_blank" rel="noopener noreferrer" class="hover:text-[#E67E22] transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.1 1.75 2.9 2.9 0 0 1 2.31-4.64 2.88 2.88 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-.01-.01z"/></svg>
                            TikTok
                        </a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@LascancionesdeunPapa" target="_blank" rel="noopener noreferrer" class="hover:text-[#E67E22] transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            YouTube
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Legal -->
            <div class="space-y-4">
                <h4 class="font-bold">Legal</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="{{ route('privacy') }}" class="hover:text-[#E67E22] transition-colors">Privacidad</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-[#E67E22] transition-colors">Términos</a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-white/20 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-white/60">
                <p>&copy; {{ now()->year }} CRUXYS MUSIC. Todos los derechos reservados.</p>
                <p>Hecho con <span class="text-[#E67E22]">♥</span> por Las Canciones de un Papá</p>
            </div>
        </div>
    </div>
</footer>
