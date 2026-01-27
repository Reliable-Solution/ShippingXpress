@if(isDarkThemeEnabled())
<img src="{{ asset('img/logo-small-white.png') }}" alt="" width="{{ $width }}">
@else
<img src="{{ asset('img/logo-small-dark.png') }}" alt="" width="{{ $width }}">
@endif
