<footer class="bg-[#0a1220] text-slate-300 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand -->
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-4 no-underline">
                    <img src="/images/logo.png" alt="IHURIRO" class="w-9 h-9 object-contain rounded-lg bg-white/95 p-0.5">
                    <span class="font-display text-xl font-bold text-white tracking-tight">IHURIRO</span>
                </a>
                <p class="text-xs text-slate-400 leading-relaxed max-w-xs">
                    Beauty and wellness salon booking across Rwanda and Kenya. Compare locations, prices, and book real-time appointments online.
                </p>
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
            <a href="https://www.instagram.com/baraksoftwares/?hl=en" target="_blank" class="text-slate-400 hover:text-white no-underline transition-colors">
                Made by <span class="text-white font-medium">Baraka Softwares</span>
            </a>
        </div>
    </div>
</footer>
