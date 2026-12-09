<?php
require 'funzioni.php';
$titolo = 'Carrello';
$pagina = 'carrello';
$prodotti = caricaProdotti();

// Se è stato premuto un pulsante (aggiungi, più, meno, rimuovi, svuota)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $azione = $_POST['azione'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $prodotto = trovaProdotto($prodotti, $id);

    if ($azione == 'aggiungi' && $prodotto != null) {
        if (isset($_SESSION['carrello'][$id])) {
            $_SESSION['carrello'][$id]++;
        } else {
            $_SESSION['carrello'][$id] = 1;
        }
        $_SESSION['avviso'] = $prodotto['name'] . ' aggiunto al carrello';
    }

    if ($azione == 'piu' && isset($_SESSION['carrello'][$id]) && $_SESSION['carrello'][$id] < 99) {
        $_SESSION['carrello'][$id]++;
    }

    if ($azione == 'meno' && isset($_SESSION['carrello'][$id])) {
        $_SESSION['carrello'][$id]--;
        if ($_SESSION['carrello'][$id] <= 0) {
            unset($_SESSION['carrello'][$id]);
        }
    }

    if ($azione == 'rimuovi') {
        unset($_SESSION['carrello'][$id]);
    }

    if ($azione == 'svuota') {
        $_SESSION['carrello'] = [];
        $_SESSION['avviso'] = 'Carrello svuotato';
    }

    // Dopo aver aggiunto un prodotto torno alla pagina da cui arrivo (home o menù)
    $ritorno = $_POST['ritorno'] ?? 'carrello.php';
    if (!in_array($ritorno, ['index.php', 'menu.php'])) {
        $ritorno = 'carrello.php';
    }
    header('Location: ' . $ritorno);
    exit;
}

require 'header.php';
$totale = 0;
?>
<main>
    <section class="page-hero">
        <span class="eyebrow">Il tuo ordine</span>
        <h1>Il tuo carrello</h1>
        <p>Simulazione: nessun pagamento e nessun ordine reale.</p>
    </section>

    <section class="section cart-page">
        <?php if (count($_SESSION['carrello']) == 0) { ?>
            <p class="muted">Il carrello è vuoto.</p>
            <a class="btn" href="menu.php">Vai al menù</a>
        <?php } else { ?>
            <?php
            foreach ($_SESSION['carrello'] as $id => $quantita) {
                $p = trovaProdotto($prodotti, $id);
                if ($p == null) {
                    continue;
                }
                $totale += $p['price'] * $quantita;
                ?>
                <div class="cart-item">
                    <div>
                        <strong><?= htmlspecialchars($p['name']) ?></strong>
                        <small><?= euro($p['price']) ?> cad.</small>
                    </div>
                    <div class="qty">
                        <form method="post"><input type="hidden" name="id" value="<?= $id ?>"><button name="azione" value="meno" aria-label="Diminuisci">−</button></form>
                        <span><?= $quantita ?></span>
                        <form method="post"><input type="hidden" name="id" value="<?= $id ?>"><button name="azione" value="piu" aria-label="Aumenta">+</button></form>
                        <form method="post"><input type="hidden" name="id" value="<?= $id ?>"><button name="azione" value="rimuovi" aria-label="Rimuovi">✕</button></form>
                    </div>
                </div>
            <?php } ?>

            <div class="cart-total">Totale <strong><?= euro($totale) ?></strong></div>

            <div class="actions">
                <a class="btn" href="menu.php">Continua a ordinare</a>
                <form method="post"><button class="btn secondary" name="azione" value="svuota">Svuota carrello</button></form>
            </div>
        <?php } ?>
    </section>
</main>
<?php require 'footer.php'; ?>
