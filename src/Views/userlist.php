<h2>User List</h2>

<a href="?action=index">
    Add User
</a>

<br><br>

<table border="1"
       cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
</tr>

<?php foreach($users as $user): ?>

<tr>

<td><?= $user['id'] ?></td>

<td><?= $user['name'] ?></td>

<td><?= $user['email'] ?></td>

</tr>

<?php endforeach; ?>

</table>