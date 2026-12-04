@props(['waktu'])
@switch($waktu)
    @case('pagi')
        <svg class="tic" viewBox="0 0 24 24" aria-hidden="true"><defs><clipPath id="tc"><rect width="24" height="17"/></clipPath></defs><g clip-path="url(#tc)"><g class="sunup ph"><path class="rays ph" d="M19.5 17.0L22.5 17.0M17.7 21.8L20.0 23.7M13.3 24.4L13.8 27.3M8.3 23.5L6.8 26.1M5.0 19.6L2.1 20.6M5.0 14.4L2.1 13.4M8.2 10.5L6.7 7.9M13.3 9.6L13.8 6.7M17.7 12.2L20.0 10.3" stroke="#FFD27A" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="5" fill="#FFD27A"/></g></g><path d="M2 18.5h20" stroke="#fff" stroke-width="1.6" stroke-linecap="round" opacity=".7"/></svg>
        @break
    @case('siang')
        <svg class="tic" viewBox="0 0 24 24" aria-hidden="true"><path class="rays ph" d="M19.0 12.0L22.5 12.0M16.9 16.9L19.4 19.4M12.0 19.0L12.0 22.5M7.1 16.9L4.6 19.4M5.0 12.0L1.5 12.0M7.1 7.1L4.6 4.6M12.0 5.0L12.0 1.5M16.9 7.1L19.4 4.6" stroke="#FFD27A" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="4.2" fill="#FFD27A"/></svg>
        @break
    @case('sore')
        <svg class="tic" viewBox="0 0 24 24" aria-hidden="true"><defs><clipPath id="tc"><rect width="24" height="16"/></clipPath></defs><g clip-path="url(#tc)"><g class="sunup ph"><circle cx="12" cy="15" r="5.5" fill="#FFA86B"/></g></g><path d="M3 17.5h18M6 20.5h12" stroke="#fff" stroke-width="1.6" stroke-linecap="round" opacity=".7"/></svg>
        @break
    @default
        <svg class="tic" viewBox="0 0 24 24" aria-hidden="true"><path class="mn ph" d="M20 14.5A8 8 0 019.5 4 8 8 0 1020 14.5z" fill="#FFE9A8"/><circle class="tw ph" cx="19" cy="5" r="1.1" fill="#fff"/><circle class="tw ph" style="--od:-1s" cx="15.5" cy="3" r=".8" fill="#fff"/></svg>
        @break
@endswitch
