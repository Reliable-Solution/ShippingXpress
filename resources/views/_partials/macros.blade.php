@if(isDarkThemeEnabled())
<img src="{{ ($generalSettings && $generalSettings->favicon_logo) ? asset('img/' . $generalSettings->favicon_logo) : asset('img/logo-white.png') }}" alt="" width="{{ $width }}">
@else
<img src="{{ ($generalSettings && $generalSettings->company_logo) ? asset('img/' . $generalSettings->company_logo) : asset('img/logo-dark.png') }}" alt="" width="{{ $width }}">
@endif
