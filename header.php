<?php
// Parte iniziale di ogni pagina: <head>, logo e menù di navigazione.
// Prima di includerlo la pagina deve impostare $titolo e $pagina.

// Messaggio da mostrare una volta sola 
$avviso = '';
if (isset($_SESSION['avviso'])) {
    $avviso = $_SESSION['avviso'];
    unset($_SESSION['avviso']);
}

// Restituisce "active" se il link è quello della pagina corrente
function attivo($nomePagina, $pagina)
{
    return $nomePagina == $pagina ? 'active' : '';
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Mamma Pizza! Pizzeria italiana, menù e prenotazioni dimostrative.">
    <title><?= $titolo ?> | Mamma Pizza!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><img src="images/logo.png" alt="Logo Mamma Pizza"><span>Mamma Pizza!</span></a>

    <!-- Menù per il telefono: la checkbox nascosta apre e chiude il menù (vedi style.css) -->
    <input type="checkbox" id="nav-toggle" class="nav-check">
    <label for="nav-toggle" class="nav-toggle" aria-label="Apri menù">☰</label>

    <nav id="site-nav" aria-label="Navigazione principale">
        <a href="index.php" class="<?= attivo('home', $pagina) ?>">Home</a>
        <a href="menu.php" class="<?= attivo('menu', $pagina) ?>">Il menù</a>
        <a href="chi-siamo.html" class="<?= attivo('chi-siamo', $pagina) ?>">Chi siamo</a>
        <a href="offerte.html" class="<?= attivo('offerte', $pagina) ?>">Offerte</a>
        <a href="contatti.php" class="<?= attivo('contatti', $pagina) ?>">Contatti</a>
        <a href="carrello.php" class="cart-trigger">🛒 Carrello <span><?= contaCarrello() ?></span></a>
    </nav>
</header>
<?php if ($avviso != '') { ?>
    <p class="avviso"><?= htmlspecialchars($avviso) ?></p>
<?php } ?>
