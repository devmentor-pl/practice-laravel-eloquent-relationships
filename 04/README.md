> :white_check_mark: *Jeśli będziesz mieć problem z rozwiązaniem tego zadania, poproś o pomoc na odpowiednim kanale na Slacku, tj. `s6e06-laravel-eloquent-relationships` (dotyczy [mentee](https://devmentor.pl/mentoring-javascript/)) lub na ogólnodostępnej i bezpłatnej [społeczności na Discordzie](https://devmentor.pl/discord). Pamiętaj, aby treść Twojego wpisu spełniała [odpowiednie kryteria](https://devmentor.pl/jak-prosic-o-pomoc/).*

&nbsp;

# `#04` Laravel: Eloquent Relationships (1-6)

W tym przypadku  utwórzymy relację polimorficzną 1:n zgodnie z wytycznymi:

Historia Zmian / Logi (`ActivityLog`) dla Faktur (`Invoice`) i Klientów (`Client`). Księgowość wymaga śledzenia zmian. Chcemy wiedzieć, kto i kiedy edytował dane klienta, oraz kto i kiedy zmienił status faktury (np. z "Szkic" na "Zatwierdzona"). Zamiast tworzyć osobne tabele `invoice_logs` i `client_logs`, tworzymy jedną uniwersalną tabelę logów.

Struktura bazy danych:

- Tabela `invoices`: id, number
- Tabela `clients`: id, name, nip
- Tabela a`ctivity_logs`: id, message, user_id, loggable_id, loggable_type

PS. Jak już wszystko będzie działać to użyj `trait` do ograniczenia powielania kodu.

&nbsp;
> :no_entry: *Jeśli nie posiadasz materiałów do tego zadania tj. **Wideo**, znajdziesz je na stronie [laracasts.com](https://laracasts.com/referral/bogolubow)*

> :arrow_left: [*poprzednie zadanie*](./../03) | [*następne zadanie*](./../05) :arrow_right:
