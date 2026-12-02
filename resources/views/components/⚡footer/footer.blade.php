<footer id="footer-contact" class="bg-[#060504] text-ivory-muted border-t border-primary/30 mt-auto">
    <!-- Newsletter Subscription Banner -->
    <div class="border-b border-primary/20 bg-obsidian-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="text-center lg:text-left">
                    <h3 class="font-serif text-2xl font-bold text-accent">Subscribe to ASMIUA 2027 × APSSM Updates</h3>
                    <p class="text-sm text-ivory-muted mt-1">Receive official circulars on abstract deadlines, scientific program releases, and Bali travel advisories.</p>
                </div>
                <form onsubmit="handleNewsletterSubmit(event)" class="w-full max-w-md">
                    <div class="join w-full shadow-lg">
                        <input id="newsletter-email" type="email" required placeholder="Enter your email address..." class="input input-bordered border-primary/40 join-item w-full bg-obsidian text-ivory placeholder:text-ivory-muted/50 focus:outline-none focus:border-primary rounded-l-xl" />
                        <button type="submit" class="btn bg-radial text-error from-secondary to-primary hover:brightness-110 text-obsidian border-none join-item px-6 font-extrabold rounded-r-xl">
                            Subscribe
                        </button>
                    </div>
                    <p id="newsletter-feedback" class="text-xs text-accent mt-2 hidden"></p>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Footer Links & Secretariat Info -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Brand Info -->
            <div class="space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-full bg-obsidian-card border border-primary flex items-center justify-center text-accent font-serif font-extrabold">
                        50
                    </div>
                    <div>
                        <span class="font-serif font-extrabold text-lg text-accent block leading-none">50th ASMIUA</span>
                        <span class="font-serif font-bold text-xs text-primary tracking-wider">× 21st APSSM 2027</span>
                    </div>
                </div>
                <p class="text-xs leading-relaxed text-ivory-muted/80">
                    The 50th Annual Scientific Meeting of Indonesian Urological Association (IAUI) in conjunction with 21st Biennial Meeting of the Asia Pacific Society for Sexual Medicine (APSSM).
                </p>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-serif font-bold text-accent text-sm uppercase tracking-wider mb-4">Quick Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#welcome" class="hover:text-accent transition-colors">Welcome Messages</a></li>
                    <li><a href="#key-dates" class="hover:text-accent transition-colors">Important Dates & Deadlines</a></li>
                    <li><a href="#program" class="hover:text-accent transition-colors">Scientific Program</a></li>
                    <li><a href="#speakers" class="hover:text-accent transition-colors">Keynote Speakers</a></li>
                    <li><a href="#venue" class="hover:text-accent transition-colors">BNDCC Venue & Hotels</a></li>
                </ul>
            </div>

            <!-- Affiliated Societies -->
            <div>
                <h4 class="font-serif font-bold text-accent text-sm uppercase tracking-wider mb-4">Affiliated Societies</h4>
                <ul class="space-y-2 text-xs text-ivory-muted">
                    <li>• Ikatan Dokter Indonesia (IDI)</li>
                    <li>• Indonesian Urological Association (IAUI)</li>
                    <li>• Asia Pacific Society for Sexual Medicine (APSSM)</li>
                    <li>• Indonesian Society of Uro-Oncology (InaSoU)</li>
                    <li>• Indonesian Genitourinary Reconstructive Society (InaGURS)</li>
                    <li>• Indonesian Society of Female & Functional Urology (InaSTU)</li>
                </ul>
            </div>

            <!-- Congress Secretariat -->
            <div>
                <h4 class="font-serif font-bold text-accent text-sm uppercase tracking-wider mb-4">Congress Secretariat</h4>
                <ul class="space-y-3 text-sm text-ivory-muted">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-primary mt-1"></i>
                        <span>ASMIUA 2027 × APSSM Secretariat<br>Kawasan Pariwisata Nusa Dua Lot NW/1, Benoa, Bali 80363</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-primary"></i>
                        <a href="mailto:secretariat@asmiua2027-apssm.org" class="hover:text-accent">secretariat@asmiua2027-apssm.org</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-primary"></i>
                        <span>+62 361 773 5027</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-12 pt-8 border-t border-primary/15 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-ivory-muted/70">
            <p>&copy; 2027 50th ASMIUA (IAUI) & 21st APSSM. All Rights Reserved.</p>
            <div class="flex gap-5">
                <a href="#" class="hover:text-accent">Privacy Policy</a>
                <a href="#" class="hover:text-accent">Terms & Conditions</a>
                <a href="#" class="hover:text-accent">SKP & CME Accreditation</a>
            </div>
        </div>
    </div>
</footer>