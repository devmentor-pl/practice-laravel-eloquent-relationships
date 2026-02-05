> :white_check_mark: *Jeśli będziesz mieć problem z rozwiązaniem tego zadania, poproś o pomoc na odpowiednim kanale na Slacku, tj. `s6e06-laravel-eloquent-relationships` (dotyczy [mentee](https://devmentor.pl/mentoring/)) lub na ogólnodostępnej i bezpłatnej [społeczności na Discordzie](https://devmentor.pl/discord). Pamiętaj, aby treść Twojego wpisu spełniała [odpowiednie kryteria](https://devmentor.pl/jak-prosic-o-pomoc/).*

&nbsp;

# `#01` Laravel: Eloquent Relationships (1-6)

Zainstaluj projekt Laravel w katalogu `app-relationships`. Następnie opracuj ralacje 1:1 (model, migration, factory) zgodnie z poniższymi wymogami.

ażda faktura zatwierdzona w systemie może zostać zafiskalizowana na drukarce fiskalnej. Otrzymuje wtedy unikalne dane (numer paragonu, unikalny kod haszujący z drukarki, data fiskalizacji). Te dane są ściśle przypisane do jednej faktury i jedna faktura ma tylko jeden zestaw takich danych.

Struktura bazy danych:

- Tabela `invoices`: id, number, total_amount
- Tabela `fiscal_data`: id, invoice_id, receipt_number, fiscal_hash


PS. Zastanów się co robi poniższe rozwiązanie i czy przypadkiem nie będzie przydatne w Twoim rozwiązaniu: `$table->foreignId('invoice_id')->constrained()->cascadeOnDelete()->unique();`

&nbsp;
> :no_entry: *Jeśli nie posiadasz materiałów do tego zadania tj. **Wideo**, znajdziesz je na stronie [laracasts.com](https://laracasts.com/referral/bogolubow)*

> :arrow_left: ~~*poprzednie zadanie*~~ | [*następne zadanie*](./../02) :arrow_right:
