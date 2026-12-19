<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="@yield('description')">
<meta name="keywords" content="LPSE Indonesia">
<meta name="author" content="LPSE Indonesia">
<meta property="og:title" content="@yield('title', config('app.name'))">
<meta property="og:description" content="@yield('description','')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image',asset('/assets/images/lpseindonesia.webp'))">
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:title" content="@yield('title', config('app.name'))">
<meta property="twitter:description" content="@yield('description','')">
<meta property="twitter:url" content="{{ url()->current() }}">
<meta property="twitter:image" content="@yield('og_image',asset('/assets/images/lpseindonesia.webp'))">
<title>@yield('title')</title>