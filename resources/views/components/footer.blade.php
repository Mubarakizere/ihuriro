<footer class="bg-[#0a1220] text-slate-300 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand -->
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-4 no-underline">
                    <img src="/images/logo.png" alt="IHURIRO" class="w-9 h-9 object-contain rounded-lg bg-white/95 p-0.5">
                    <span class="font-display text-xl font-bold text-white tracking-tight">IHURIRO</span>
                </a>
                <p class="text-xs text-slate-400 leading-relaxed mb-5 max-w-xs">
                    Beauty and wellness salon booking across Rwanda and Kenya. Compare locations, prices, and book real-time appointments online.
                </p>
                <div class="flex items-center gap-2.5">
                    <a href="https://divahousebeauty.com" target="_blank" aria-label="Instagram"
                       class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:text-[#d8b467] hover:border-[#d8b467]/40 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.057-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://divahousebeauty.com" target="_blank" aria-label="Facebook"
                       class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:text-[#d8b467] hover:border-[#d8b467]/40 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Platform -->
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-widest text-white mb-4">Platform</h4>
                <ul class="space-y-2.5 text-xs list-none p-0 m-0">
                    <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Home</a></li>
                    <li><a href="{{ route('providers.index') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Salons Near You</a></li>
                    <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Our Services</a></li>
                    <li><a href="{{ route('booking.create') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Book Appointment</a></li>
                    <li><a href="{{ route('booking.my-bookings') }}" class="text-slate-400 hover:text-white no-underline transition-colors">My Bookings</a></li>
                </ul>
            </div>

            <!-- Ecosystem -->
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-widest text-white mb-4">Ecosystem</h4>
                <ul class="space-y-2.5 text-xs list-none p-0 m-0">
                    <li><a href="https://divahousebeauty.com" target="_blank" class="text-slate-400 hover:text-[#d8b467] no-underline transition-colors">Diva House Shop</a></li>
                    <li><a href="https://academy.divahousebeauty.com" target="_blank" class="text-slate-400 hover:text-[#d8b467] no-underline transition-colors">Beauty Academy</a></li>
                    <li><a href="{{ route('provider.login') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Provider Portal</a></li>
                    <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white no-underline transition-colors">Sign In</a></li>
                </ul>
            </div>

            <!-- Locations & Contact -->
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-widest text-white mb-4">Locations &amp; Contact</h4>
                <ul class="space-y-2.5 text-xs text-slate-400 list-none p-0 m-0">
                    <li>Kigali, Rwanda</li>
                    <li>Nairobi — Bihi Towers, Moi Avenue</li>
                    <li>Mombasa — Bamburi Fisheries</li>
                    <li class="pt-1">
                        <a href="tel:+250780159059" class="text-slate-300 hover:text-white no-underline">+250 780 159 059</a>
                    </li>
                    <li>
                        <a href="mailto:info@divahousebeauty.com" class="text-slate-300 hover:text-white no-underline">info@divahousebeauty.com</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
            <p class="m-0">© {{ date('Y') }} IHURIRO. All rights reserved.</p>
            <a href="https://stockcenterapp.com" target="_blank" class="text-slate-400 hover:text-white no-underline transition-colors">
                Made by <span class="text-white font-medium">Izere Moubarak</span>
            </a>
        </div>
    </div>
</footer>
