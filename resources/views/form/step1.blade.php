<form method="POST" action="step1">
    @csrf
    Name:
    <input type="text" name="name"><br>

    Age:
    <input type="number" name="age"><br>

    <button type="submit">Next</button>
</form>
