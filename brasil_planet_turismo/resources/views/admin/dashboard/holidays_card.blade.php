<div class="card-body">
    @php
        $colors = ['#2e5492', '#ff6f3c', '#6bbf50', '#eec447'];
    @endphp
    @foreach ($holidays as $holiday)
        @php
            $color = \Arr::random($colors);
            $start = \Carbon\Carbon::parse($holiday->start_date);
            $end = \Carbon\Carbon::parse($holiday->end_date);
            $isSingleDay = $start->equalTo($end);
        @endphp

        <div class="d-flex mt-4 justify-content-between align-items-start gap-2 flex-wrap" style="border: 1px solid {{ $color }}; padding: 24px; border-radius: 16px;">
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="" />
                <div>
                    <h6>{{ $holiday->title }}</h6>
                    <p class="mb-0 text-sm">
                        @if ($isSingleDay)
                            On {{ $start->format('F jS') }}
                        @else
                            Starting from {{ $start->format('F jS') }} to {{ $end->format('F jS') }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div style="width: 10px; height: 10px; border-radius: 10px; background-color: {{ $color }};"></div>
                <p class="mb-0">{{ $start->format('F j, Y') }}</p>
            </div>
        </div>
    @endforeach
</div>
