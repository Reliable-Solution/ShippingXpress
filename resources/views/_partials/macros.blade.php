@if(isDarkThemeEnabled())
<img src="{{ asset('img/logo-small-white.svg') }}" alt="" width="{{ $width }}">
@else
<img src="{{ asset('img/logo-small-dark.svg') }}" alt="" width="{{ $width }}">
@endif