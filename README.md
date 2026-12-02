# Langarlog

Langarlog records one langar service: the menu, how many plates, who led the seva, and what ran short.

![List in Langarlog](docs/screenshots/list.svg)

![Form in Langarlog](docs/screenshots/form.svg)

![Pocket view of Langarlog](docs/screenshots/pocket.svg)

Langarlog is a Sikhism desk for **Langar Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Langar** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Langarlog, that week is not a banner. You open **Langar** and write **Service** while the date is still true. Langarlog records one langar service: the menu, how many plates, who led the seva, and what ran short.

## How it looks

The three pictures are this product. The list shows saved langar rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Service | `service_label` | string | written by the steward |
| Served | `served_on` | date | written by the steward |
| Menu | `menu_name` | string | written by the steward |
| Plates | `plates` | int | written by the steward |
| Seva lead | `seva_lead` | string | written by the steward |
| Ran short | `ran_short` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Service.** On the Langar form this is the string a steward fills for Langarlog. A saved example from the seeder looks like: Service 1.

**Served.** On the Langar form this is the date a steward fills for Langarlog. A saved example from the seeder looks like: 2026-12-02.

**Menu.** On the Langar form this is the string a steward fills for Langarlog. A saved example from the seeder looks like: Menu 1.

**Plates.** On the Langar form this is the int a steward fills for Langarlog. A saved example from the seeder looks like: 3.

**Seva lead.** On the Langar form this is the string a steward fills for Langarlog. A saved example from the seeder looks like: Seva lead 1.

**Ran short.** On the Langar form this is the bool a steward fills for Langarlog. A saved example from the seeder looks like: yes.

**Note.** On the Langar form this is the text a steward fills for Langarlog. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Service | Served | Menu | Plates | Seva lead | Ran short | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Service 1 | 2026-12-02 | Menu 1 | 3 | Seva lead 1 | yes | Notes for note on record 1. |
| Service 2 | 2026-12-03 | Menu 2 | 7 | Seva lead 2 | no | Notes for note on record 2. |
| Service 3 | 2026-12-04 | Menu 3 | 11 | Seva lead 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Langar can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts langar rows and families.
3. Open **Langar**. Edit a seeded row or create one.
4. Fill Service, Served, Menu, Plates, Seva lead, Ran short, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Langarlog does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `langar_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Served** falls due.
- Let two people edit the same Langarlog row without overwriting each other’s last note.
- Keep a weekly digest that lists open langar rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

