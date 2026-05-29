<h2>Add User</h2>

<form method="POST"
      action="?action=save">

    <input
        type="text"
        name="name"
        placeholder="Name"
        required
    >

    <br><br>

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
    >

    <br><br>

    <button type="submit">
        Save
    </button>

</form>

<br>

<a href="?action=list">
    View Users
</a>