<h1>Catalogue</h1>
<p><?= $total ?> document(s)</p>
 
<table>
    <thead>
    <tr>
        <th>Référence</th>
        <th>Type</th>
        <th>Titre</th>
        <th>Auteur ou réalisateur</th>
        <th>Statut</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($documents as $id => $document) : ?>
        <tr>
            <td><?= e($document->getReference()) ?></td>
            <td><?= e($document->type()) ?></td>
            <td><a href="/catalogue/<?= $id ?>"><?= e($document->getTitre()) ?></a></td>
            <td><?= e($document->createur()) ?></td>
            <td>
                <span class="pastille <?= $document->estDisponible() ? 'dispo' : 'sorti' ?>">
                    <?= e($document->getStatut()->libelle()) ?>
                </span>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
 
<?php if ($pages > 1) : ?>
    <nav class="pagination">
        <?php if ($page > 1) : ?>
            <a href="/catalogue?page=<?= $page - 1 ?>">Précédent</a>
        <?php endif; ?>
 
        <?php for ($numero = 1; $numero <= $pages; $numero++) : ?>
            <?php if ($numero === $page) : ?>
                <span class="courante"><?= $numero ?></span>
            <?php else : ?>
                <a href="/catalogue?page=<?= $numero ?>"><?= $numero ?></a>
            <?php endif; ?>
        <?php endfor; ?>
 
        <?php if ($page < $pages) : ?>
            <a href="/catalogue?page=<?= $page + 1 ?>">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>