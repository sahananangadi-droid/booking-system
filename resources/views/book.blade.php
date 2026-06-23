<h1>Book Room</h1>

<form method="POST" action="/book">
    @csrf

    <input type="hidden" name="room_id" value="{{ $room->id }}">

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Date:</label>
    <input type="date" name="date" required><br><br>

    <button type="submit">Book</button>
</form>
