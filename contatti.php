<?php
require 'funzioni.php';
$titolo = 'Contatti';
$pagina = 'contatti';

$esitoContatto = '';
$esitoPrenotazione = '';

// Aggiunge un elemento in fondo a un file JSON (se il file non c'è lo crea)
function salvaInJson($nomeFile, $dati)
{
    $elenco = [];
    if (file_exists($nomeFile)) {
        $elenco = json_decode(file_get_contents($nomeFile), true);
    }
    $elenco[] = $dati;
    file_put_contents($nomeFile, json_encode($elenco, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $nome = trim($_POST['nome'] ?? '');

    // ----- Modulo "Mandaci un messaggio" -----
    if ($tipo == 'contatto') {
        $email = trim($_POST['email'] ?? '');
        $messaggio = trim($_POST['messaggio'] ?? '');

        if ($nome == '' || $email == '' || $messaggio == '') {
            $esitoContatto = 'Compila tutti i campi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $esitoContatto = "L'indirizzo email non è valido.";
        } else {
            salvaInJson('messaggi.json', [
                'nome' => $nome,
                'email' => $email,
                'messaggio' => $messaggio,
                'inviato_il' => date('Y-m-d H:i')
            ]);
            $esitoContatto = 'Grazie ' . $nome . ', il tuo messaggio è stato salvato.';
        }
    }

    // ----- Modulo "Richiedi un tavolo" -----
    if ($tipo == 'prenotazione') {
        $persone = (int) ($_POST['persone'] ?? 0);
        $data = $_POST['data'] ?? '';
        $orario = $_POST['orario'] ?? '';

        if ($nome == '' || $data == '' || $orario == '') {
            $esitoPrenotazione = 'Compila tutti i campi.';
        } elseif ($persone < 1 || $persone > 20) {
            $esitoPrenotazione = 'Il numero di persone deve essere tra 1 e 20.';
        } elseif ($data < date('Y-m-d')) {
            $esitoPrenotazione = 'Non puoi prenotare per un giorno già passato.';
        } elseif (date('N', strtotime($data)) == 1) {
            // date('N') restituisce il giorno della settimana: 1 = lunedì ... 7 = domenica
            $esitoPrenotazione = 'Il lunedì la pizzeria è chiusa. Scegli un altro giorno.';
        } elseif ($orario < '18:00') {
            $esitoPrenotazione = 'Apriamo alle 18:00.';
        } else {
            salvaInJson('prenotazioni.json', [
                'nome' => $nome,
                'persone' => $persone,
                'data' => $data,
                'orario' => $orario
            ]);
            $esitoPrenotazione = 'Prenotazione salvata per ' . $persone . ' persone il ' . date('d/m/Y', strtotime($data)) . ' alle ' . $orario . '.';
        }
    }
}

require 'header.php';
?>
<main>
    <section class="page-hero">
        <span class="eyebrow">Scrivici</span>
        <h1>Contatti e prenotazioni</h1>
        <p>Moduli dimostrativi: i dati vengono salvati in un file JSON, non inviati al ristorante.</p>
    </section>

    <section class="section contact-grid">
        <div class="contact-info">
            <h2>Dove siamo</h2>
            <p><strong>Indirizzo:</strong> da definire</p>
            <p><strong>Telefono:</strong> da definire</p>
            <p><strong>Email:</strong> da definire</p>
            <p><strong>Social:</strong> profili da definire</p>
            <p class="muted">La mappa sarà inserita quando sarà disponibile l'indirizzo.</p>
            <h3>Orari di apertura</h3>
            <ul class="hours">
                <li><span>Lunedì</span><b>Chiuso</b></li>
                <li><span>Martedì - Giovedì</span><b>18:00 - 23:00</b></li>
                <li><span>Venerdì - Sabato</span><b>18:00 - 00:00</b></li>
                <li><span>Domenica</span><b>18:00 - 23:00</b></li>
            </ul>
        </div>

        <div class="forms">
            <form class="form-card" method="post" action="contatti.php">
                <h2>Mandaci un messaggio</h2>
                <input type="hidden" name="tipo" value="contatto">
                <label>Nome<input name="nome" required maxlength="80"></label>
                <label>Email<input type="email" name="email" required></label>
                <label>Messaggio<textarea name="messaggio" required rows="4" maxlength="1000"></textarea></label>
                <button class="btn" type="submit">Invia messaggio</button>
                <p class="form-result"><?= htmlspecialchars($esitoContatto) ?></p>
            </form>

            <form class="form-card" method="post" action="contatti.php">
                <h2>Richiedi un tavolo</h2>
                <input type="hidden" name="tipo" value="prenotazione">
                <label>Nome<input name="nome" required maxlength="80"></label>
                <label>Numero di persone<input type="number" name="persone" min="1" max="20" value="2" required></label>
                <label>Data<input type="date" name="data" min="<?= date('Y-m-d') ?>" required></label>
                <label>Orario<input type="time" name="orario" min="18:00" max="23:59" required></label>
                <button class="btn" type="submit">Prenota</button>
                <p class="form-result"><?= htmlspecialchars($esitoPrenotazione) ?></p>
            </form>
        </div>
    </section>
</main>
<?php require 'footer.php'; ?>
