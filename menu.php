<?php
require 'funzioni.php';
$titolo = 'Il nostro menù';
$pagina = 'menu';
$prodotti = caricaProdotti();
$categorie = elencoCategorie($prodotti);

// Leggo la ricerca e la categoria scelte nel modulo (metodo GET)
$cerca = '';
if (isset($_GET['cerca'])) {
    $cerca = trim($_GET['cerca']);
}
$categoriaScelta = 'tutte';
if (isset($_GET['categoria'])) {
    $categoriaScelta = $_GET['categoria'];
}

// Tengo solo i prodotti che corrispondono alla ricerca e alla categoria
$trovati = [];
foreach ($prodotti as $p) {
    $categoriaOk = ($categoriaScelta == 'tutte' || $p['category'] == $categoriaScelta);
    // stripos cerca un testo dentro un altro senza badare a maiuscole/minuscole
    $testoOk = ($cerca == '' || stripos($p['name'] . ' ' . $p['description'], $cerca) !== false);
    if ($categoriaOk && $testoOk) {
        $trovati[] = $p;
    }
}

require 'header.php';
?>
<main>
    <section class="page-hero">
        <span class="eyebrow">Scegli quello che ami</span>
        <h1>Il nostro menù</h1>
        <p>Pizze, fritti, dolci e bevande. Tutti i prezzi in euro.</p>
    </section>

    <section class="section">
        <form class="menu-controls" method="get" action="menu.php">
            <label class="search-label">Cerca un prodotto
                <input name="cerca" type="search" placeholder="Es. Margherita, tiramisù..." value="<?= htmlspecialchars($cerca) ?>">
            </label>
            <label>Categoria
                <select name="categoria">
                    <option value="tutte">Tutte le categorie</option>
                    <?php foreach ($categorie as $c) { ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?= $c == $categoriaScelta ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
                    <?php } ?>
                </select>
            </label>
            <button class="btn" type="submit">Cerca</button>
        </form>

        <p class="muted">Ogni prodotto ha una propria immagine illustrativa. Le fotografie sono rappresentazioni e non foto reali del locale.</p>

        <?php if (count($trovati) == 0) { ?>
            <p class="empty">Nessun prodotto trovato. Prova un'altra ricerca.</p>
        <?php } else { ?>
            <div class="product-grid">
                <?php
                foreach ($trovati as $p) {
                    schedaProdotto($p, 'menu.php');
                }
                ?>
            </div>
        <?php } ?>
    </section>
</main>
<?php require 'footer.php'; ?>
