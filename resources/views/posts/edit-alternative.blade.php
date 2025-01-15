<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @livewireStyles
    @mediaLibraryStyles
</head>
<body>
    <livewire:alternative-post-form :post="$post" />

    @livewireScripts
    @mediaLibraryScripts
</body>
</html>

