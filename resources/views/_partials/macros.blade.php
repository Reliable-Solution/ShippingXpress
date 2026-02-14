@if(isDarkThemeEnabled())
<img src="{{ asset('img/logo-white.png') }}" alt="" width="{{ $width }}">
@else
<img src="{{ asset('img/logo-dark.png') }}" alt="" width="{{ $width }}">
@endif
