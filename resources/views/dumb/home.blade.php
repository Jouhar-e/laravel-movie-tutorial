{{-- <div>
    <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div> --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
</head>

<body>

    <ul>
        @foreach ($menu as $key => $value)
            <li><a href="{{ $value }}">{{ $key }}</a></li>
        @endforeach
    </ul>

    <h1>Home Page</h1>
    {{-- <h2>Movies Category</h2> --}}
    {{-- {{ $name }}
    {!! $name !!} --}}
    {{-- Profile: --}}
    {{-- <ul>
        <li>{{ $user['name'] }}</li>
        <li>{{ $user['email'] }}</li> --}}
    {{-- If biasa --}}
    {{-- @if ($user['role'] == 'admin')
            <li>Admin</li>
        @else
            <li>User</li>
        @endif --}}
    {{-- If ternary --}}
    {{-- <li> {{ $user['role'] == 'admin' ? 'Admin' : ($user['role'] == 'user' ? 'User' : 'Unknown') }} </li> --}}
    {{-- </ul> --}}

    {{-- Switch percabangan --}}
    {{-- @switch($moviesCategories)
        @case('action')
            <h4>Action Movies</h4>
            @break
        @case('drama')
            <h4>Drama Movies</h4>
            @break
        @case('comedy')
            <h4>Comedy Movies</h4>
            @break
    
        @default
            <h4>Other Movies</h4>
    @endswitch --}}

    <ul>
        {{-- @for ($index = 0; $index < count($movies); $index++)
            <li>{{ $movies[$index]['title'] }} - {{ $movies[$index]['category'] }}</li>
        @endfor --}}

        {{-- @forelse ($movies as $movie)
            <li>{{ $movie['title'] }} - {{ $movie['category'] }}</li>
        @empty
            <li>No Movies Available</li>
        @endforelse --}}

        {{-- @php
            $index = 0;
        @endphp

        @while ($index < count($movies))
            <li>{{ $movies[$index]['title'] }} - {{ $movies[$index]['category'] }}</li>

            @php
                $index++;
            @endphp
        @endwhile --}}

        @foreach ($movies as $movie)
            @if ($movie['category'] == 'horror')
                {{-- @continue --}}
                @break
            @endif
            {{-- <li>{{ $movie['title'] }} - {{ $movie['category'] }}</li> --}}
        @endforeach

    </ul>

    {{-- @foreach ($movies as $movie)
        @if ($loop->first)
            <p>{{ $loop->iteration }}. First Movie : {{ $movie['title'] . $movie['category'] }}</p>
        @elseif ($loop->last)
            <p>{{ $loop->iteration }}.  Last Movie : {{ $movie['title'] . $movie['category'] }}</p>
        @else
            <p>{{ $loop->iteration }}.  {{ $movie['title'] . $movie['category'] }}</p>
        @endif
    @endforeach --}}

        @foreach ($movies as  $movie)
            {{-- <p class="{{ $movie['category'] == 'horror' ? 'text-red-500' : 'text-blue-400' }}">
                {{$movie['title']}} - {{$movie['category']}}
            </p> --}}
            @include('partials._movie', ['movie' => $movie])
        @endforeach

</body>

</html>