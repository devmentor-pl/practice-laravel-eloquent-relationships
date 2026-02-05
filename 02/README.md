> :white_check_mark: *Jeśli będziesz mieć problem z rozwiązaniem tego zadania, poproś o pomoc na odpowiednim kanale na Slacku, tj. `s6e06-laravel-eloquent-relationships` (dotyczy [mentee](https://devmentor.pl/mentoring-javascript/)) lub na ogólnodostępnej i bezpłatnej [społeczności na Discordzie](https://devmentor.pl/discord). Pamiętaj, aby treść Twojego wpisu spełniała [odpowiednie kryteria](https://devmentor.pl/jak-prosic-o-pomoc/).*

&nbsp;

# `#02` Laravel: Eloquent Relationships (1-6)

Tym razem utwórz relacje 1:n zgodnie z wytycznymi:

Faktura (`Invoice`) i Pozycje Faktury (`InvoiceItem`). To serce systemu. Faktura jest nagłówkiem, ale to, co sprzedajemy (usługi, towary), znajduje się w pozycjach. Jedna faktura ma wiele pozycji (wierszy), ale konkretna pozycja (np. "Usługa programistyczna - 5h") należy tylko do tej jednej faktury.

Struktura bazy danych:

- Tabela `invoices`: id, number, client_id
- Tabela `invoice_items`: id, invoice_id, description, quantity, unit_price, vat_rate


PS. Jeśli uznasz, że potrzebujesz dodatkowych tabel to możesz je utworzyć

&nbsp;
> :no_entry: *Jeśli nie posiadasz materiałów do tego zadania tj. **Wideo**, znajdziesz je na stronie [laracasts.com](https://laracasts.com/referral/bogolubow)*

> :arrow_left: [*poprzednie zadanie*](./../01) | [*następne zadanie*](./../03) :arrow_right:
