@unless(request()->routeIs('ads.show'))
<meta property="og:type" content="website">
<meta property="og:site_name" content="janaydey.com">
<meta property="og:title" content="janaydey.com - Buy, Sell, Discover">
<meta property="og:description" content="Pakistan mein free classified ads. Mobile, gari, ghar aur bohat kuch khareedein aur bechein.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('images/jd-banner.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endunless
