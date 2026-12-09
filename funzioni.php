<?php
// Questo file viene incluso all'inizio di ogni pagina.
// Avvia la sessione (serve per il carrello) e contiene le funzioni comuni.

date_default_timezone_set('Europe/Rome');
session_start();

// Se il carrello non esiste ancora, lo creiamo vuoto.
// Il carrello è un array associativo: id del prodotto => quantità
if (!isset($_SESSION['carrello'])) {
    $_SESSION['carrello'] = [];
}

// Legge il file products.json e restituisce l'array dei prodotti
function caricaProdotti()
{
    $testo = file_get_contents('products.json');
    return json_decode($testo, true);
}

// Cerca un prodotto in base al suo id. Se non lo trova restituisce null.
function trovaProdotto($prodotti, $id)
{
    foreach ($prodotti as $p) {
        if ($p['id'] == $id) {
            return $p;
        }
    }
    return null;
}

// Restituisce l'elenco delle categorie, senza ripetizioni
function elencoCategorie($prodotti)
{
    $categorie = [];
    foreach ($prodotti as $p) {
        if (!in_array($p['category'], $categorie)) {
            $categorie[] = $p['category'];
        }
    }
    return $categorie;
}

// Formatta un prezzo in euro, ad esempio 7.5 diventa "7,50 €"
function euro($prezzo)
{
    return number_format($prezzo, 2, ',', '.') . ' €';
}

// Conta quanti prodotti ci sono nel carrello in tutto
function contaCarrello()
{
    $totale = 0;
    foreach ($_SESSION['carrello'] as $quantita) {
        $totale += $quantita;
    }
    return $totale;
}

// Scrive la scheda HTML di un prodotto (usata in home e nel menù)
function schedaProdotto($p, $pagina)
{
    $nome = htmlspecialchars($p['name']);
    $categoria = htmlspecialchars($p['category']);
    $descrizione = $p['description'] != '' ? htmlspecialchars($p['description']) : 'Disponibile nel nostro menù';
    ?>
    <article class="product-card">
        <img src="<?= $p['image'] ?>" alt="Immagine illustrativa: <?= $categoria ?>" loading="lazy">
        <div class="product-body">
            <span class="eyebrow"><?= $categoria ?></span>
            <h3><?= $nome ?></h3>
            <p><?= $descrizione ?></p>
            <div class="product-bottom">
                <strong><?= euro($p['price']) ?></strong>
                <form method="post" action="carrello.php">
                    <input type="hidden" name="azione" value="aggiungi">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="ritorno" value="<?= $pagina ?>">
                    <button class="btn small" type="submit">+ Aggiungi</button>
                </form>
            </div>
        </div>
    </article>
    <?php
}
