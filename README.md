# Kehillahall

Kehillahall names a community gathering, the host, the topic, and whether it is open to people who are new.

![List in Kehillahall](docs/screenshots/list.svg)

![Form in Kehillahall](docs/screenshots/form.svg)

![Pocket view of Kehillahall](docs/screenshots/pocket.svg)

Kehillahall is a Judaism desk for **Jewish Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Community** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Kehillahall, that week is not a banner. You open **Community** and write **Gathering** while the date is still true. Kehillahall names a community gathering, the host, the topic, and whether it is open to people who are new.

## Screens

The three pictures are this product. The list shows saved community rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Gathering | `gathering_name` | string | written by the steward |
| Host | `host_name` | string | written by the steward |
| Meets | `meets_on` | date | written by the steward |
| Topic | `topic_name` | string | written by the steward |
| Open to newcomers | `open_new` | bool | written by the steward |
| Seats | `seats` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Gathering.** On the Community form this is the string a steward fills for Kehillahall. A saved example from the seeder looks like: Gathering 1.

**Host.** On the Community form this is the string a steward fills for Kehillahall. A saved example from the seeder looks like: Host 1.

**Meets.** On the Community form this is the date a steward fills for Kehillahall. A saved example from the seeder looks like: 2026-12-02.

**Topic.** On the Community form this is the string a steward fills for Kehillahall. A saved example from the seeder looks like: Topic 1.

**Open to newcomers.** On the Community form this is the bool a steward fills for Kehillahall. A saved example from the seeder looks like: yes.

**Seats.** On the Community form this is the int a steward fills for Kehillahall. A saved example from the seeder looks like: 3.

**Note.** On the Community form this is the text a steward fills for Kehillahall. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Gathering | Host | Meets | Topic | Open to newcomers | Seats | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Gathering 1 | Host 1 | 2026-12-02 | Topic 1 | yes | 3 | Notes for note on record 1. |
| Gathering 2 | Host 2 | 2026-12-03 | Topic 2 | no | 7 | Notes for note on record 2. |
| Gathering 3 | Host 3 | 2026-12-04 | Topic 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Community can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts community rows and households.
3. Open **Community**. Edit a seeded row or create one.
4. Fill Gathering, Host, Meets, Topic, Open to newcomers, Seats, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Kehillahall does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `kehilla_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Host** falls due.
- Let two people edit the same Kehillahall row without overwriting each other’s last note.
- Keep a weekly digest that lists open community rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

