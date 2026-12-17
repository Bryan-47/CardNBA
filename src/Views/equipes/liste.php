<h2>Équipes</h2>

<ul>
    <?php foreach ($equipes as $equipe): ?>
        <li>
            <a href="/equipes/<?= $this->e($equipe->getId()) ?>"><?= $this->e($equipe->getNom()) ?></a>
            (<?= $this->e($equipe->getAbreviation()) ?>)
        </li>
    <?php endforeach; ?>
</ul>
