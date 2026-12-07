<div>
    <livewire:breadcrumbs title="Registration" category="Registration & Accommodation" />

    <section class="py-16 sm:py-24 bg-base-300 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @foreach($registrations as $registration)
            <p>{{$registration->catReg->category_registration}}</p>
            <p>{{$registration->title}}</p>
            @endforeach
            {{-- @foreach ($categories as $category)
            <p>{{$category->category_registration}}</p>
            @endforeach --}}
        </div>
    </section>
</div>