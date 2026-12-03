<footer id="footer-contact" class="bg-base-300 border-t-2 border-primary mt-auto">
    <div class="border-b border-primary/20 ">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <h3 class="text-4xl font-bold text-accent">ASMIUA × APSSM </h3>
                <p class="text-sm mt-1 italic">Theme: Advancing Urology in the Asia Pacific</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <div class="space-y-4">
                <img src="{{asset('assets/images/logo-dark.png')}}" alt="ASMIUA 2027 × APSSM Logo" class="w-44 md:w-36">
                <p class="text-xs leading-relaxed text-ivory-muted/80">
                    The 50th Annual Scientific Meeting of <br> Indonesian Urological Association (ASMIUA 2027) <br>
                    in conjunction with <br> 21st Biennal Meeting of the <br> Asia Pacific Society for Sexual Medicine
                    (APSSM)
                </p>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="Instagram"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" aria-label="Mobile"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-solid fa-mobile-screen-button"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-serif font-bold text-accent text-sm uppercase tracking-wider mb-4">Quick Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#welcome" class="hover:text-accent transition-colors">Welcome Messages</a></li>
                    <li><a href="#key-dates" class="hover:text-accent transition-colors">Important Dates & Deadlines</a>
                    </li>
                    <li><a href="#program" class="hover:text-accent transition-colors">Scientific Program</a></li>
                    <li><a href="#speakers" class="hover:text-accent transition-colors">Keynote Speakers</a></li>
                    <li><a href="#venue" class="hover:text-accent transition-colors">BNDCC Venue & Hotels</a></li>
                </ul>
            </div>

            <!-- Congress Secretariat -->
            <div>
                <h4 class="font-serif font-bold text-accent text-sm uppercase tracking-wider mb-4">Congress Secretariat
                </h4>
                <ul class="space-y-3 text-sm text-ivory-muted">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-primary mt-1"></i>
                        <span>ASMIUA 2027 × APSSM Secretariat<br>Kawasan Pariwisata Nusa Dua Lot NW/1, Benoa, Bali
                            80363</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-primary"></i>
                        <a href="mailto:secretariat@asmiua2027-apssm.org"
                            class="hover:text-accent">secretariat@asmiua2027-apssm.org</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-primary"></i>
                        <span>+62 361 773 5027</span>
                    </li>
                </ul>
            </div>

        </div>

        <div
            class="mt-12 pt-8 border-t border-primary/15 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-ivory-muted/70">
            <p>MIS - IT Pharma-Pro © {{ now()->year }}</p>
            <div class="flex gap-5">
                <a href="#" class="hover:text-accent">Privacy Policy</a>
                <a href="#" class="hover:text-accent">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>