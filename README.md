# Jarsave

Jarsave names a jar, the target, what is already in it, and the date you want it full.

![List of Savings Goal records in Jarsave](docs/screenshots/list.svg)

![New Jars form in Jarsave](docs/screenshots/form.svg)

![Pocket view of Jarsave](docs/screenshots/pocket.svg)

Jarsave is the Savings Goal for a person in Lagos. The only working list in the admin is **Jars**. Records live in `save_goals`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Jarsave when they need jar written down before the day moves on. Jarsave names a jar, the target, what is already in it, and the date you want it full. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Jars, and add a row. Each row is one savings goal entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Jarsave screens, not a shared mock. The list shows saved rows. The form shows a new jars entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Jar, Target, Saved, Full by.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Jar | `jar` | string | free value |
| Target | `target` | decimal | free value |
| Saved | `saved` | decimal | free value |
| Full by | `full_by` | date | free value |
| Note | `note` | text | free value |

- **Jar** (`jar`) is the string a person fills when they are working in Jarsave. On the Jars screen it is not optional decoration. Example: Jar 1.
- **Target** (`target`) is the decimal a person fills when they are working in Jarsave. On the Jars screen it is not optional decoration. Example: 18.50.
- **Saved** (`saved`) is the decimal a person fills when they are working in Jarsave. On the Jars screen it is not optional decoration. Example: 18.50.
- **Full by** (`full_by`) is the date a person fills when they are working in Jarsave. On the Jars screen it is not optional decoration. Example: 2026-12-02.
- **Note** (`note`) is the text a person fills when they are working in Jarsave. On the Jars screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Jar | Target | Saved | Full by | Note |
| --- | --- | --- | --- | --- |
| Jar 1 | 18.50 | 18.50 | 2026-12-02 | Notes for note on record 1. |
| Jar 2 | 36.50 | 36.50 | 2026-12-03 | Notes for note on record 2. |
| Jar 3 | 54.50 | 54.50 | 2026-12-04 | Notes for note on record 3. |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many jars rows exist.
3. Open **Jars**.
4. Create a row. Start with **Jar**.
5. Fill Target, Saved, Full by, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Jarsave does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on savings goal.

## What ships next

- Export the `save_goals` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Target** falls due.
- Let two people share one Jarsave login without overwriting each other's last edit.
- Add a quiet weekly email that lists open jars rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

