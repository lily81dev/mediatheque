<h1><?= e($document->getTitre()) ?></h1>
 
<dl>
    <dt>Référence</dt>
    <dd><?= e($document->getReference()) ?></dd>
 
    <dt>Type</dt>
    <dd><?= e($document->type()) ?></dd>
 
    <dt>Auteur ou réalisateur</dt>
    <dd><?= e($document->createur()) ?></dd>
 
    <dt>Statut</dt>
    <dd>
        <span class="pastille <?= $document->estDisponible() ? 'dispo' : 'sorti' ?>">
            <?= e($document->getStatut()->libelle()) ?>
        </span>
    </dd>
 
    <dt>Durée de prêt</dt>
    <dd><?= $document->dureePret() ?> jours</dd>
</dl>
 
<p><a href="/catalogue">← Retour au catalogue</a></p>
