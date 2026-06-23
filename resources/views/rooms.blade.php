<!DOCTYPE html>
<html>
<head>
    <title>Rooms</title>
</head>
<body>

    <h1>Available Rooms</h1>

    <!-- ✅ Success Message -->
    @if(session('success'))
        <p style="color:green; font-weight:bold;">
            {{ session('success') }}
        </p>
    @endif

    <!-- ✅ Rooms List -->
    @foreach($rooms as $room)
        <div style="border:1px solid black; padding:10px; margin:10px;">
            <h3>{{ $room->name }}</h3>
            <p>Price: ₹{{ $room->price }}</p>

            @if($room->available)
                <a href="/book/{{ $room->id }}">Book Now</a>
            @else
                <p style="color:red;">Not Available</p>
            @endif
        </div>
    @endforeach

</body>
</html>

