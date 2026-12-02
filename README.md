# Vedapage

Vedapage stores one hymn you read, the veda it belongs to, the translation, and the line you marked.

![List in Vedapage](docs/screenshots/list.svg)

![Form in Vedapage](docs/screenshots/form.svg)

![Pocket view of Vedapage](docs/screenshots/pocket.svg)

Vedapage is a Hinduism desk for **Vedas Reader**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Vedas** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Vedapage, that week is not a banner. You open **Vedas** and write **Hymn** while the date is still true. Vedapage stores one hymn you read, the veda it belongs to, the translation, and the line you marked.

## Visuals

The three pictures are this product. The list shows saved vedas rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Hymn | `hymn_ref` | string | written by the steward |
| Veda | `veda_name` | select | rig, sama, yajur, atharva |
| Read | `read_on` | date | written by the steward |
| Translation | `translation` | string | written by the steward |
| Marked line | `marked_line` | string | written by the steward |
| Study circle | `study` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Hymn.** On the Vedas form this is the string a steward fills for Vedapage. A saved example from the seeder looks like: Hymn 1.

**Veda.** On the Vedas form this is the select a steward fills for Vedapage. A saved example from the seeder looks like: rig.

**Read.** On the Vedas form this is the date a steward fills for Vedapage. A saved example from the seeder looks like: 2026-12-02.

**Translation.** On the Vedas form this is the string a steward fills for Vedapage. A saved example from the seeder looks like: Translation 1.

**Marked line.** On the Vedas form this is the string a steward fills for Vedapage. A saved example from the seeder looks like: Marked line 1.

**Study circle.** On the Vedas form this is the bool a steward fills for Vedapage. A saved example from the seeder looks like: yes.

**Note.** On the Vedas form this is the text a steward fills for Vedapage. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Hymn | Veda | Read | Translation | Marked line | Study circle | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Hymn 1 | rig | 2026-12-02 | Translation 1 | Marked line 1 | yes | Notes for note on record 1. |
| Hymn 2 | sama | 2026-12-03 | Translation 2 | Marked line 2 | no | Notes for note on record 2. |
| Hymn 3 | yajur | 2026-12-04 | Translation 3 | Marked line 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Vedas can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts vedas rows and families.
3. Open **Vedas**. Edit a seeded row or create one.
4. Fill Hymn, Veda, Read, Translation, Marked line, Study circle, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Vedapage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `veda_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Veda** falls due.
- Let two people edit the same Vedapage row without overwriting each other’s last note.
- Keep a weekly digest that lists open vedas rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

