# Wake

Wake is an alarm with a label, a time, the days it rings, and whether it is armed.

![List of Alarm Clock Smart records in Wake](docs/screenshots/list.svg)

![New Alarms form in Wake](docs/screenshots/form.svg)

![Pocket view of Wake](docs/screenshots/pocket.svg)

Wake is the Alarm Clock Smart for a person in Lisbon. The only working list in the admin is **Alarms**. Records live in `wake_alarms`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Wake when they need label written down before the day moves on. Wake is an alarm with a label, a time, the days it rings, and whether it is armed. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Alarms, and add a row. Each row is one alarm clock smart entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Wake screens, not a shared mock. The list shows saved rows. The form shows a new alarms entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Time, Days, Armed.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Time | `time_hm` | string | free value |
| Days | `days` | string | free value |
| Armed | `armed` | bool | free value |

- **Label** (`label`) is the string a person fills when they are working in Wake. On the Alarms screen it is not optional decoration. Example: Label 1.
- **Time** (`time_hm`) is the string a person fills when they are working in Wake. On the Alarms screen it is not optional decoration. Example: Time 1.
- **Days** (`days`) is the string a person fills when they are working in Wake. On the Alarms screen it is not optional decoration. Example: Days 1.
- **Armed** (`armed`) is the bool a person fills when they are working in Wake. On the Alarms screen it is not optional decoration. Example: yes.

## A worked week

| Label | Time | Days | Armed |
| --- | --- | --- | --- |
| Label 1 | Time 1 | Days 1 | yes |
| Label 2 | Time 2 | Days 2 | no |
| Label 3 | Time 3 | Days 3 | yes |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many alarms rows exist.
3. Open **Alarms**.
4. Create a row. Start with **Label**.
5. Fill Time, Days, Armed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Wake does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on alarm clock smart.

## Road ahead

- Export the `wake_alarms` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Time** falls due.
- Let two people share one Wake login without overwriting each other's last edit.
- Add a quiet weekly email that lists open alarms rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

