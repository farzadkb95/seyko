{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><changefreq>daily</changefreq></url>
    <url><loc>{{ route('shop.index') }}</loc><changefreq>daily</changefreq></url>
    <url><loc>{{ route('pages.about') }}</loc><changefreq>monthly</changefreq></url>
    <url><loc>{{ route('pages.contact') }}</loc><changefreq>monthly</changefreq></url>
    @foreach($categories as $c)
        <url><loc>{{ route('shop.index', ['category' => $c->slug]) }}</loc><lastmod>{{ $c->updated_at?->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($products as $p)
        <url><loc>{{ route('shop.show', $p->slug) }}</loc><lastmod>{{ $p->updated_at?->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
