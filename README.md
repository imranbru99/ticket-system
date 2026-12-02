# Ticketdesk

Ticketdesk is a ticket with a subject, a priority, an owner, and an open flag.

![List of Ticket System records in Ticketdesk](docs/screenshots/list.svg)

![New Tickets form in Ticketdesk](docs/screenshots/form.svg)

![Pocket view of Ticketdesk](docs/screenshots/pocket.svg)

Ticketdesk is the Ticket System for a person in Nairobi. The only working list in the admin is **Tickets**. Records live in `support_tickets`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Ticketdesk when they need subject written down before the day moves on. Ticketdesk is a ticket with a subject, a priority, an owner, and an open flag. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Tickets, and add a row. Each row is one ticket system entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Ticketdesk screens, not a shared mock. The list shows saved rows. The form shows a new tickets entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Subject, Priority, Owner, Open.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Subject | `subject` | string | free value |
| Priority | `priority` | select | low, normal, high |
| Owner | `owner` | string | free value |
| Open | `open` | bool | free value |

- **Subject** (`subject`) is the string a person fills when they are working in Ticketdesk. On the Tickets screen it is not optional decoration. Example: Subject 1.
- **Priority** (`priority`) is the select a person fills when they are working in Ticketdesk. On the Tickets screen it is not optional decoration. Example: low.
- **Owner** (`owner`) is the string a person fills when they are working in Ticketdesk. On the Tickets screen it is not optional decoration. Example: Owner 1.
- **Open** (`open`) is the bool a person fills when they are working in Ticketdesk. On the Tickets screen it is not optional decoration. Example: yes.

## A worked week

| Subject | Priority | Owner | Open |
| --- | --- | --- | --- |
| Subject 1 | low | Owner 1 | yes |
| Subject 2 | normal | Owner 2 | no |
| Subject 3 | high | Owner 3 | yes |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many tickets rows exist.
3. Open **Tickets**.
4. Create a row. Start with **Subject**.
5. Fill Priority, Owner, Open.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Ticketdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on ticket system.

## Road ahead

- Export the `support_tickets` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Priority** falls due.
- Let two people share one Ticketdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open tickets rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

