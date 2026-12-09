<?php
require 'funzioni.php';
$titolo = 'Home';
$pagina = 'home';
$prodotti = caricaProdotti();
$preferite = ['Margherita', 'Diavola', 'Pistacchiosa'];
require 'header.php';
?>
<main>
    <section class="hero">
        <img src="images/margherita.jpg" alt="Pizza margherita appena sfornata">
        <div class="hero-shade"></div>
        <div class="hero-copy">
            <span class="eyebrow">Benvenuti da Mamma Pizza!</span>
            <h1>Il gusto della tradizione,<br>la bontà della pizza.</h1>
            <p>Impasti preparati con cura, ingredienti di qualità e un'atmosfera che sa di casa.</p>
            <div class="actions">
                <a class="btn" href="menu.php">Scopri il nostro menù</a>
                <a class="btn outline" href="contatti.php">Contattaci</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <span class="eyebrow">Le preferite</span>
            <h2>Le pizze più amate</h2>
            <p>Una selezione da non perdere.</p>
        </div>
        <div class="product-grid">
            <?php
            foreach ($prodotti as $p) {
                if (in_array($p['name'], $preferite)) {
                    schedaProdotto($p, 'index.php');
                }
            }
            ?>
        </div>
    </section>

    <section class="split section">
        <img src="images/speciale.jpg" alt="Pizza würstel e patatine">
        <div>
            <span class="eyebrow">Il nostro stile</span>
            <h2>Una pizza, tanti momenti da condividere.</h2>
            <p>Dal classico alla specialità più creativa, c'è sempre qualcosa di buono da scoprire.</p>
            <a class="text-link" href="chi-siamo.html">Scopri chi siamo →</a>
        </div>
    </section>

    <section class="promo-band">
        <span class="eyebrow">Offerte dimostrative</span>
        <h2>Scopri le proposte del momento</h2>
        <p>Le offerte sono esempi per il progetto scolastico.</p>
        <a class="btn" href="offerte.html">Vedi le offerte</a>
    </section>
</main>
<?php require 'footer.php'; ?>
