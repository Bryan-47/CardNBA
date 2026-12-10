<h2>Administration</h2>

<table border="1" cellpadding="4">
    <tr><th>ID</th><th>Pseudo</th><th>Email</th><th>Rôle</th><th>Équipe</th></tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $this->e($u->getId()) ?></td>
            <td><?= $this->e($u->getUsername()) ?></td>
            <td><?= $this->e($u->getEmail()) ?></td>
            <td><?= $this->e($u->getRole()) ?></td>
            <td><?= $u->getEquipeId() === null ? '-' : $this->e($u->getEquipeId()) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
