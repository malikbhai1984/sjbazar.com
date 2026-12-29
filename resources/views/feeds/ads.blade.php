<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
<channel>
<title>Janaydey.com — Latest Ads</title>
<link>https://janaydey.com</link>
<description>Commission-free classifieds in Pakistan</description>
@foreach($ads as $ad)
<item>
<title><![CDATA[{{ $ad->title }}]]></title>
<link>{{ url("/ads/" . $ad->slug) }}</link>
<guid isPermaLink="true">{{ url("/ads/" . $ad->slug) }}</guid>
<pubDate>{{ optional($ad->created_at)->toRfc2822String() }}</pubDate>
<description><![CDATA[{!! \Illuminate\Support\Str::limit(strip_tags($ad->description ?? ""), 240) !!}]]></description>
</item>
@endforeach
</channel>
</rss>
