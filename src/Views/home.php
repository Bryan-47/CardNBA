<?php if ($user === null): ?>
    <h2>Bienvenue sur CardNBA</h2>
    <p>Collectionne les cartes de tes joueurs NBA préférés.</p>
    <p><a href="/login">Connecte-toi</a> ou <a href="/signup">inscris-toi</a> pour consulter les équipes.</p>
<?php else: ?>
    <h2>Bienvenue, <?= $this->e($user->getUsername()) ?> !</h2>
    <p>Tu es connecté avec l'adresse <?= $this->e($user->getEmail()) ?>.</p>
    <p>Rôle : <strong><?= $this->e($user->getRole()) ?></strong></p>

    <?php if ($user->isModerateur()): ?>
        <p>Tu modères l'équipe n°<?= $this->e($user->getEquipeId()) ?>.</p>
    <?php elseif ($user->isAdmin()): ?>
        <p>Tu as accès à toutes les équipes et à la page <a href="/admin">Administration</a>.</p>
    <?php endif; ?>

    <p><a href="/equipes">Voir les équipes</a></p>
<?php endif; ?>
