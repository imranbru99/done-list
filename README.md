# Donelog

Donelog is a record of work already finished, kept so a week does not disappear.

![List of Done List records in Donelog](docs/screenshots/list.svg)

![New Done form in Donelog](docs/screenshots/form.svg)

![Pocket view of Donelog](docs/screenshots/pocket.svg)

Donelog is the Done List for a person in Porto. The only working list in the admin is **Done**. Records live in `finished_works`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Donelog when they need finished work written down before the day moves on. Donelog is a record of work already finished, kept so a week does not disappear. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Done, and add a row. Each row is one done list entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Donelog screens, not a shared mock. The list shows saved rows. The form shows a new done entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Finished work, Finished, Effort, Worth keeping.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Finished work | `title` | string | free value |
| Finished | `finished_on` | date | free value |
| Effort | `effort` | select | small, medium, large |
| Worth keeping | `proud` | bool | free value |
| Lesson | `lesson` | text | free value |

- **Finished work** (`title`) is the string a person fills when they are working in Donelog. On the Done screen it is not optional decoration. Example: Finished work 1.
- **Finished** (`finished_on`) is the date a person fills when they are working in Donelog. On the Done screen it is not optional decoration. Example: 2026-12-02.
- **Effort** (`effort`) is the select a person fills when they are working in Donelog. On the Done screen it is not optional decoration. Example: small.
- **Worth keeping** (`proud`) is the bool a person fills when they are working in Donelog. On the Done screen it is not optional decoration. Example: yes.
- **Lesson** (`lesson`) is the text a person fills when they are working in Donelog. On the Done screen it is not optional decoration. Example: Notes for lesson on record 1..

## Sample entries

| Finished work | Finished | Effort | Worth keeping | Lesson |
| --- | --- | --- | --- | --- |
| Finished work 1 | 2026-12-02 | small | yes | Notes for lesson on record 1. |
| Finished work 2 | 2026-12-03 | medium | no | Notes for lesson on record 2. |
| Finished work 3 | 2026-12-04 | large | yes | Notes for lesson on record 3. |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many done rows exist.
3. Open **Done**.
4. Create a row. Start with **Finished work**.
5. Fill Finished, Effort, Worth keeping, Lesson.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Donelog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on done list.

## Later

- Export the `finished_works` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Finished** falls due.
- Let two people share one Donelog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open done rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

