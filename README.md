# Mamma Pizza! 🍕

Sito web di una pizzeria realizzato come progetto scolastico di **TPSIT**.

## Autori

(in ordine alfabetico per cognome)

- Mariastella Brancati
- Leonardo Caruso
- Esmeralda Catizone
- Francesca Moroni
- Nicoletta Pisani

## Tecnologie usate

**HTML**, **CSS**, **PHP** e **JSON**. 

## Come avviare il sito

Il sito è in PHP, quindi serve un server locale (Laragon o XAMPP).

## File del progetto

| `funzioni.php` | Avvia la sessione e contiene le funzioni comuni (lettura del JSON, prezzi, carrello) |
| `header.php` | Parte iniziale di ogni pagina: head, logo e menù di navigazione |
| `footer.php` | Parte finale di ogni pagina |
| `index.php` | Home, con le pizze preferite lette da `products.json` |
| `menu.php` | Catalogo dei 47 prodotti, con ricerca e filtro per categoria (modulo GET) |
| `carrello.php` | Carrello salvato nella sessione PHP (`$_SESSION`): aggiungi, +, −, rimuovi, svuota |
| `chi-siamo.html` | Presentazione della pizzeria |
| `offerte.html` | Offerte dimostrative |
| `contatti.php` | Orari e due moduli (POST) controllati in PHP; i dati vengono salvati in `messaggi.json` e `prenotazioni.json` |
| `products.json` | Elenco dei prodotti con nome, descrizione, prezzo, categoria e immagine |
| `style.css` | Grafica; il menù per il telefono si apre con una checkbox nascosta (solo CSS) |
| `images/` | Immagini dei prodotti e del locale |

> Le pagine `chi-siamo.html` e `offerte.html` non hanno parti dinamiche, quindi sono in HTML semplice: intestazione e piè di pagina sono scritti direttamente dentro il file e il pulsante del carrello non mostra il numero dei prodotti.

> I file `messaggi.json` e `prenotazioni.json` vengono creati automaticamente al primo invio dei moduli.

## Note

- Le foto sono illustrative, non foto reali del locale.
- Le offerte sono dimostrative e non modificano il totale del carrello.
- Nessun pagamento, ordine o messaggio viene inviato realmente.
- Indirizzo, telefono, email e social sono da definire.
