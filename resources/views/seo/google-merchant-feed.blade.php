<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
    <channel>
        <title>{{ config('app.name', 'Nai Printers') }} products</title>
        <link>{{ rtrim((string) config('seo.site_url'), '/') }}</link>
        <description>Product feed for {{ config('app.name', 'Nai Printers') }}</description>
        @foreach($products as $product)
            <item>
                <g:id>{{ $product['id'] }}</g:id>
                <g:title>{{ $product['title'] }}</g:title>
                <g:description>{{ $product['description'] }}</g:description>
                <g:link>{{ $product['link'] }}</g:link>
                <g:image_link>{{ $product['image_link'] }}</g:image_link>
                <g:availability>{{ $product['availability'] }}</g:availability>
                <g:price>{{ $product['price'] }}</g:price>
                <g:condition>{{ $product['condition'] }}</g:condition>
                <g:brand>{{ $product['brand'] }}</g:brand>
                @if($product['product_type'])
                    <g:product_type>{{ $product['product_type'] }}</g:product_type>
                @endif
                <g:identifier_exists>{{ $product['identifier_exists'] }}</g:identifier_exists>
            </item>
        @endforeach
    </channel>
</rss>
