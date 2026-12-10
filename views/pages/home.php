<section class="wrap home-hero" aria-labelledby="home-title">
    <div class="home-copy">
        <?php kicker('Jaisalmer, Rajasthan'); ?>
        <h1 id="home-title">Stay in the<br>Golden City.<br><em>Ride into <span>the Thar.</span></em></h1>
        <p>A guest house in Jaisalmer and camel safaris into the Thar Desert.</p>
        <div class="actions">
            <?php linkTo('/safaris/','Explore safaris','button');linkTo('/stay/','Explore rooms','textlink'); ?>
        </div>
    </div>
    <?php editorialVisual('home/hero','desert',true); ?>
</section>
<div class="wrap home-paths">
    <section class="home-path home-path-safari" aria-labelledby="home-safari">
        <?php kicker('The Thar Desert'); ?>
        <h2 id="home-safari">Wanderlust<br>Desert Safari</h2>
        <p>Sunset rides, nights under the stars, and private camel safaris.</p>
        <?php linkTo('/safaris/#compare','Compare safaris','textlink'); ?>
    </section>
    <section class="home-path home-path-stay" aria-labelledby="home-stay">
        <div>
            <?php kicker('Jaisalmer'); ?>
            <h2 id="home-stay">Wanderlust<br>Guest House</h2>
            <p>A base in town before or after your desert trip.</p>
            <?php linkTo('/stay/','Explore the stay','textlink'); ?>
        </div>
        <?php editorialVisual('home/stay','city',false,'(max-width: 650px) 37vw, 18vw'); ?>
    </section>
</div>
<section class="wrap home-combined" aria-labelledby="home-combined">
    <h2 id="home-combined">Make one trip of it.</h2>
    <?php linkTo(urlEnquiry('combined'),'Plan a stay + safari','textlink'); ?>
</section>
<?php finder(); ?>
