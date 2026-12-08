<div>
    <livewire:breadcrumbs title="Abstract Submission" category="Abstract" />
    <section class="py-16 sm:py-24 bg-base-200 md:-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="w-full mb-6 gap-2 ">
                @foreach ($guidelineAbstracts as $abstract)
                <div
                    class="card bg-base-300 border border-accent/30 shadow-xs rounded-xl mb-5 opacity-0 animate-fade-up animation-delay-300">
                    <div class="card-body p-5 space-y-3">
                        <h4 class="card-title text-lg font-bold text-secondary border-l-4 border-primary pl-3">{{
                            $abstract->title }}</h4>
                        {!! str($abstract->description)->markdown()->sanitizeHtml() !!}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-accent/30">
        <div class="py-12  px-5 sm:px-8 lg:px-12 max-w-7xl mx-auto">
            <div class="card bg-base-300 border border-accent/30 shadow-xs rounded-xl mb-5 opacity-0 animate-fade-up animation-delay-400">
                <div class="card-body p-5 space-y-3">
                    <h4 class="card-title text-lg font-bold text-secondary border-l-4 border-primary pl-3">Frequently
                        asked questions</h4>
                    @foreach ($faqs as $faq)
                    <div class="collapse collapse-arrow bg-base-100 border border-base-300 rounded-lg">
                        <input type="radio" name="my-accordion-2" />
                        <div class="collapse-title font-semibold text-secondary">{{ $faq->title }}</div>
                        <div class="collapse-content text-sm">
                            {!! str($faq->description)->markdown()->sanitizeHtml() !!}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </section>

</div>