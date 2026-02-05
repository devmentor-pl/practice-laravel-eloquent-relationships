> :white_check_mark: *Jeśli będziesz mieć problem z rozwiązaniem tego zadania, poproś o pomoc na odpowiednim kanale na Slacku, tj. `s6e06-laravel-eloquent-relationships` (dotyczy [mentee](https://devmentor.pl/mentoring-javascript/)) lub na ogólnodostępnej i bezpłatnej [społeczności na Discordzie](https://devmentor.pl/discord). Pamiętaj, aby treść Twojego wpisu spełniała [odpowiednie kryteria](https://devmentor.pl/jak-prosic-o-pomoc/).*

&nbsp;

# `#03` Laravel: Eloquent Relationships (1-6)

Tym razem utwórz relacje n:m zgodnie z wytycznymi:

Faktury (`Invoice`) i Zamówienia (`Order`). W systemach B2B relacja ta często nie jest prosta (1:1).

- Klient składa 3 małe zamówienia w ciągu miesiąca, a na koniec wystawiamy mu jedną fakturę zbiorczą (jedna faktura -> wiele zamówień).
- Klient składa jedno ogromne zamówienie, które realizujemy etapami, wystawiając faktury częściowe (jedno zamówienie -> wiele faktur).

Dlatego potrzebujemy tabeli łączącej.

Struktura bazy danych:

- Tabela `invoices`: id, number
- Tabela `orders`: id, order_number
- Tabela pośrednia `invoice_order`: invoice_id, order_id


&nbsp;
> :no_entry: *Jeśli nie posiadasz materiałów do tego zadania tj. **Wideo**, znajdziesz je na stronie [laracasts.com](https://laracasts.com/referral/bogolubow)*

> :arrow_left: [*poprzednie zadanie*](./../02) | [*następne zadanie*](./../04) :arrow_right:
