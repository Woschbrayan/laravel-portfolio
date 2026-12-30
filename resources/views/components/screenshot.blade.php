@props(['slug', 'file'])
@php([$width, $height] = getimagesize(public_path("img/projects/$file")))
<img src="/img/projects/{{ $file }}" alt="{{ __("projects.$slug.image") }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes }}>
