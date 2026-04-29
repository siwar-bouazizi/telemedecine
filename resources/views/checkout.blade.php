<form action="/checkout/session" method="POST">
    @csrf

    <div>
        <label>Nom</label>
        <input type="text" name="name" required>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <button type="submit">Payer</button>
</form>