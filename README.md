# Supportlog

Supportlog is a support contact: the channel, the issue, and the reply.

![List of Customer Support Log records in Supportlog](docs/screenshots/list.svg)

![New Support log form in Supportlog](docs/screenshots/form.svg)

![Pocket view of Supportlog](docs/screenshots/pocket.svg)

Supportlog is the Customer Support Log for a person in Penang. The only working list in the admin is **Support log**. Records live in `support_logs`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Supportlog when they need customer written down before the day moves on. Supportlog is a support contact: the channel, the issue, and the reply. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Support log, and add a row. Each row is one customer support log entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Supportlog screens, not a shared mock. The list shows saved rows. The form shows a new support log entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Customer, Channel, Issue, Reply.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Customer | `customer` | string | free value |
| Channel | `channel` | select | email, phone, chat |
| Issue | `issue` | text | free value |
| Reply | `reply` | text | free value |

- **Customer** (`customer`) is the string a person fills when they are working in Supportlog. On the Support log screen it is not optional decoration. Example: Customer 1.
- **Channel** (`channel`) is the select a person fills when they are working in Supportlog. On the Support log screen it is not optional decoration. Example: email.
- **Issue** (`issue`) is the text a person fills when they are working in Supportlog. On the Support log screen it is not optional decoration. Example: Notes for issue on record 1..
- **Reply** (`reply`) is the text a person fills when they are working in Supportlog. On the Support log screen it is not optional decoration. Example: Notes for reply on record 1..

## Three saved records

| Customer | Channel | Issue | Reply |
| --- | --- | --- | --- |
| Customer 1 | email | Notes for issue on record 1. | Notes for reply on record 1. |
| Customer 2 | phone | Notes for issue on record 2. | Notes for reply on record 2. |
| Customer 3 | chat | Notes for issue on record 3. | Notes for reply on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many support log rows exist.
3. Open **Support log**.
4. Create a row. Start with **Customer**.
5. Fill Channel, Issue, Reply.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Supportlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on customer support log.

## What ships next

- Export the `support_logs` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Channel** falls due.
- Let two people share one Supportlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open support log rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

