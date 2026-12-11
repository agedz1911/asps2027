<div>
    <livewire:breadcrumbs title="Registration" category="Registration & Accommodation" />

    <section class="py-16 sm:py-24 bg-base-200 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="tabs tabs-border gap-x-1 sm:gap-x-2">
                @forelse ($regions as $region => $categories)
                <input type="radio" name="registration_regions"
                    class="tab rounded-t-xl px-5 font-semibold text-secondary/70 transition-colors hover:text-neutral checked:text-neutral"
                    aria-label="{{ $region }}"
                    @checked($loop->first) />
                <div class="tab-content w-full rounded-b-2xl rounded-tr-2xl border border-primary/60 bg-base-100 p-4 shadow-xl sm:p-8">
                    @foreach ($categories as $category)
                    <h1 class="mb-5 mt-2 border-l-4 border-warning pl-4 text-xl font-bold tracking-tight text-warning sm:text-2xl">
                        {{ $category->category_registration }}
                    </h1>
                    <div class="mb-8 overflow-x-auto rounded-xl border border-primary/50 bg-base-200 last:mb-0">
                        <table class="table min-w-190">
                            <thead class="bg-neutral/10">
                                <tr>
                                    <th scope="col" class="px-6 py-5 text-xs font-bold uppercase tracking-wider text-neutral">Category</th>
                                    <th scope="col" class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Early Bird Registration
                                        @foreach ($category->registrations->pluck('date_early_bird')->filter()->unique()->sort() as $registrationDate)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">Up to {{ \Carbon\Carbon::parse($registrationDate)->format('M j, Y') }}</div>
                                        @endforeach
                                    </th>
                                    <th scope="col" class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Regular Registration
                                        @php
                                            $regularPeriods = $category->registrations->map(function ($registration) {
                                                $start = $registration->date_early_bird
                                                    ? \Carbon\Carbon::parse($registration->date_early_bird)->addDay()->format('M j, Y')
                                                    : null;
                                                $end = $registration->date_normal_reg
                                                    ? \Carbon\Carbon::parse($registration->date_normal_reg)->format('M j, Y')
                                                    : null;

                                                if ($start && $end) {
                                                    return "{$start} - {$end}";
                                                }

                                                return $start ? "Starts {$start}" : ($end ? "- {$end}" : null);
                                            })->filter()->unique();
                                        @endphp
                                        @foreach ($regularPeriods as $period)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">{{ $period }}</div>
                                        @endforeach
                                    </th>
                                    <th scope="col" class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Late/On-site Registration
                                        @foreach ($category->registrations->pluck('date_normal_reg')->filter()->unique()->sort() as $registrationDate)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">{{ \Carbon\Carbon::parse($registrationDate)->addDay()->format('M j, Y') }} Onward</div>
                                        @endforeach
                                    </th>
                                    <th scope="col" class="px-6 py-5"><span class="sr-only">Registration link</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($category->registrations as $registration)
                                <tr class="border-primary/15 transition-colors hover:bg-primary/10">
                                    <td class="px-6 py-5 font-semibold text-gray-600">
                                        {{ $registration->title }}
                                        @if ($registration->subtitle)
                                        <div class="mt-1 text-sm font-normal text-secondary">{{ $registration->subtitle }}</div>
                                        @endif
                                    </td>
                                    @foreach (['early_bird_reg', 'normal_reg', 'onsite_reg'] as $fee)
                                    <td class="px-6 py-5 text-center font-medium tabular-nums text-base-content">
                                        @if ($registration->$fee !== null)
                                            @if (filled($category->currency)){{ $category->currency }} @endif{{ number_format($registration->$fee) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    @endforeach
                                    <td class="px-6 py-5 text-center">
                                        @if ($registration->url && filter_var($registration->url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($registration->url, PHP_URL_SCHEME)), ['http', 'https'], true))
                                        <a href="{{ $registration->url }}" class="btn btn-neutral btn-sm rounded-lg">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Register
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-neutral/70">No registrations available.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
                @empty
                <p class="w-full rounded-2xl border border-primary/50 bg-base-100 px-6 py-10 text-center text-neutral/70">No registration categories available.</p>
                @endforelse
            </div>

        </div>
    </section>

    <section class="py-16 sm:py-24 px-3 border-t border-primary/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1
                class="my-5 border-l-4 border-warning pl-4 text-xl font-extrabold leading-tight tracking-tight text-warning sm:text-3xl lg:text-4xl">
                Registration Information
            </h1>
            <div class="my-10 space-y-3">
                @foreach ($regInfos as $regInfo)
                <div class="collapse collapse-arrow rounded-xl border border-primary/50 bg-base-100 transition-colors hover:border-primary/60">
                    <input type="radio" name="my-accordion-2" />
                    <div class="collapse-title font-semibold text-neutral">{{ $regInfo->title }}</div>
                    <div class="collapse-content text-sm text-gray-600">
                        {!!str($regInfo->description)->markdown()->sanitizeHtml() !!}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>