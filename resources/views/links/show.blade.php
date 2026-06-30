<!DOCTYPE html>
<html>
<head>
    <title>Link stats</title>
</head>
<body>

<h1>Link statistics</h1>

<p>
    Original:
    <a href="{{ $link->original_url }}" target="_blank">
        {{ $link->original_url }}
    </a>
</p>

<p>
    Short:
    {{ url($link->short_code) }}
</p>

<p>
    Clicks: {{ $link->clicks_count }}
</p>

<hr>

<h3>Visits</h3>

@forelse($link->visits as $visit)
    <div>
        IP: {{ $visit->ip_address }} <br>
        Date: {{ $visit->created_at }}
    </div>
    <hr>
@empty
    <p>No visits yet</p>
@endforelse

</body>
</html>
