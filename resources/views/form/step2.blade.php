<form method="POST" action="step2">
    @csrf
    Email:
    <input type="email" name="email"><br>

    Phone:
    <input type="number" name="phone"><br>

    <button type="submit">Next</button>
</form>
