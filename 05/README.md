> :white_check_mark: *Jeśli będziesz mieć problem z rozwiązaniem tego zadania, poproś o pomoc na odpowiednim kanale na Slacku, tj. `s6e06-laravel-eloquent-relationships` (dotyczy [mentee](https://devmentor.pl/mentoring-javascript/)) lub na ogólnodostępnej i bezpłatnej [społeczności na Discordzie](https://devmentor.pl/discord). Pamiętaj, aby treść Twojego wpisu spełniała [odpowiednie kryteria](https://devmentor.pl/jak-prosic-o-pomoc/).*

&nbsp;

# `#05` Laravel: Eloquent Relationships (1-6)

W tym przypadku  utwórzymy relację polimorficzną n:m zgodnie z wytycznymi:

Etykiety/Tagi (`Tag`) dla Faktur Sprzedażowych (`Invoice`) i Faktur Zakupowych/Wydatków (`Expense`). W systemie mamy przychody (`Invoices`) i koszty (`Expenses`). Chcemy tagować oba typy dokumentów tymi samymi znacznikami, np.: "Projekt UE", "Pilne", "Do wyjaśnienia", "Q1-2024". Tag "Projekt UE" może być przypisany do wielu faktur.

Struktura bazy danych:

- Tabela `invoices` (Przychody): id, number (...)
- Tabela `expenses` (Koszty): id, merchant_name, amount
- Tabela `tags`: id, name (np. "Marketing", "Biuro")
- Tabela pośrednia `taggables`: tag_id, taggable_id, taggable_type


&nbsp;
> :no_entry: *Jeśli nie posiadasz materiałów do tego zadania tj. **Wideo**, znajdziesz je na stronie [laracasts.com](https://laracasts.com/referral/bogolubow)*

> :arrow_left: [*poprzednie zadanie*](./../04) | ~~*następne zadanie*~~ :arrow_right:
