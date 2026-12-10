<div>
    <livewire:breadcrumbs title="Venue" category="Visiting" />

    <section class="py-16 sm:py-24 bg-base-200 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left Column: The Alana Yogyakarta & Cultural Highlights -->
                <div class="lg:col-span-6 space-y-6">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-neutral leading-tight">
                        The Alana Yogyakarta Hotel & Convention Center
                    </h2>
                    <p class="text-gray-500 leading-relaxed text-sm sm:text-base">
                        The Alana Yogyakarta Hotel & Convention Center is located within the Mataram City mixed-use complex in Yogyakarta, which comprises the Alana Hotel, apartments, a citywalk, and the Mataram City International Convention Center. The hotel is also situated close to Adisucipto International Airport, Borobudur, Malioboro, and the city center.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="bg-base-100 border border-primary p-4 rounded-2xl shadow-sm">
                            <i class="fa-solid fa-bed text-warning text-xl mb-2"></i>
                            <h4 class="font-bold text-neutral text-sm">The Perfect Place with Everything You Need to Relax</h4>
                            <p class="text-xs text-gray-500 mt-1 text-justify">Alana Yogyakarta features 264 luxurious rooms and suites, showcasing a contemporary design infused with Javanese traditions. The hotel is a sanctuary equipped with everything you need to unwind—from 4-star amenities and personalized service to a spa, swimming pool, kids' club, executive lounge, dining options, and efficient meeting facilities.</p>
                        </div>
                        <div class="bg-base-100 border border-primary p-4 rounded-2xl shadow-sm">
                            <i class="fa-solid fa-hotel text-warning text-xl mb-2"></i>
                            <h4 class="font-bold text-neutral text-sm">Prepare for an Exceptional and Memorable Meeting Experience</h4>
                            <p class="text-xs text-gray-500 mt-1 text-justify">
                                The meeting spaces at The Alana Yogyakarta cater to a wide range of requirements and needs, from small-scale corporate presentations to large-scale conferences. The 2,800-square-meter indoor exhibition space can accommodate up to 3,000 guests.</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('visiting') }}" wire:navigate class="btn btn-neutral border-none rounded-full px-7 font-bold shadow-md hover:shadow-xl hover:shadow-neutral/10">
                            Explore the Special Region of Yogyakarta <i class="fa-solid fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Yogyakarta Destination Photo Collage -->
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 relative rounded-3xl overflow-hidden shadow-xl h-60 border-4 border-white">
                            <img
                                src="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=1000&q=80"
                                onerror="this.src='https://placehold.co/900x450/5B2361/FFFFFF?text=Prambanan+Temple+%26+Yogyakarta'"
                                alt=""
                                class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-linear-to-t from-neutral/90 via-transparent to-transparent flex items-end p-5">
                                <div>
                                    <span class="badge bg-warning border-none font-bold text-xs">Cultural Capital of Java</span>
                                    <p class="font-display font-bold text-white text-lg mt-1">Yogyakarta, Special Region of Yogyakarta</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-2xl overflow-hidden shadow-lg h-44 border-2 border-white">
                            <img
                                src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=600&q=80"
                                onerror="this.src='https://placehold.co/450x350/1C9EB7/FFFFFF?text=Borobudur+%26+Merapi+Mist'"
                                alt="Borobudur Temple Morning Mist"
                                class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-linear-to-t from-slate-900/80 to-transparent flex items-end p-4">
                                <p class="font-bold text-sm text-white">Borobudur & Merapi</p>
                            </div>
                        </div>

                        <div class="relative rounded-2xl overflow-hidden shadow-lg h-44 border-2 border-white">
                            <img
                                src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80"
                                onerror="this.src='https://placehold.co/450x350/F2911B/FFFFFF?text=The+Alana+Yogyakarta'"
                                alt="The Alana Yogyakarta Convention Venue"
                                class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-linear-to-t from-slate-900/80 to-transparent flex items-end p-4">
                                <p class="font-bold text-sm text-white">The Alana Convention Center</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>