<!DOCTYPE html>
<html>
<head>
    <title>Links</title>
</head>
<body>

<h1>Your Links</h1>

@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

<form method="POST" action="{{ route('links.store') }}">
    @csrf

    <input
        type="url"
        name="original_url"
        placeholder="https://example.com"
        required
    >

    <button type="submit">Create</button>
</form>

<hr>

@foreach($links as $link)
    <div>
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
        <a href="{{ route('links.show', $link) }}">
            View stats
        </a>

        <form method="POST" action="{{ route('links.destroy', $link) }}">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('Delete link?')">
                Delete
            </button>
        </form>
    </div>

    <hr>
@endforeach

</body>
</html>
