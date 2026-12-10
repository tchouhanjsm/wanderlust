<?php
declare(strict_types=1);
function safariCatalogue(): void { ?>
    <section class="wrap section safari-catalogue" id="journeys" aria-labelledby="journeys-heading">
        <div class="study-heading">
            <h2 id="journeys-heading">Five ways to explore the Thar.</h2>
            <p>Find out what each safari includes and how the day unfolds.</p>
        </div>
        <div class="study-catalogue">
            <?php foreach(catalogue() as $slug=>$safari): ?>
                <article>
                    <?php if(photoAsset('safaris/'.$slug.'/card')): ?>
                        <div class="trip-photo"><?php photoMarkup('safaris/'.$slug.'/card',false,'(max-width: 650px) 100vw, 50vw'); ?></div>
                    <?php endif; ?>
                    <p class="study-meta"><?= e($safari[2]) ?></p>
                    <h3><?= e($safari[1]) ?></h3>
                    <p><?= e($safari[3]) ?></p>
                    <a class="textlink" href="/safaris/<?= e($slug) ?>/" aria-label="View experience: <?= e($safari[1]) ?>">View experience <span aria-hidden="true">↗</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php }
