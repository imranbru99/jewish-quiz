# Torahquiz

Torahquiz writes one question from the parasha or a holiday, the answer, and the age of the class.

![List in Torahquiz](docs/screenshots/list.svg)

![Form in Torahquiz](docs/screenshots/form.svg)

![Pocket view of Torahquiz](docs/screenshots/pocket.svg)

Torahquiz is a Judaism desk for **Jewish Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Torahquiz, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Torahquiz writes one question from the parasha or a holiday, the answer, and the age of the class.

## Screens

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Answer | `answer_line` | string | written by the steward |
| Parasha source | `parasha_source` | string | written by the steward |
| Age | `age_band` | select | child, youth, adult |
| Points | `points` | int | written by the steward |
| Checked | `checked` | bool | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Torahquiz. A saved example from the seeder looks like: Question 1.

**Answer.** On the Quiz form this is the string a steward fills for Torahquiz. A saved example from the seeder looks like: Answer 1.

**Parasha source.** On the Quiz form this is the string a steward fills for Torahquiz. A saved example from the seeder looks like: Parasha source 1.

**Age.** On the Quiz form this is the select a steward fills for Torahquiz. A saved example from the seeder looks like: child.

**Points.** On the Quiz form this is the int a steward fills for Torahquiz. A saved example from the seeder looks like: 3.

**Checked.** On the Quiz form this is the bool a steward fills for Torahquiz. A saved example from the seeder looks like: yes.

**Explanation.** On the Quiz form this is the text a steward fills for Torahquiz. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Question | Answer | Parasha source | Age | Points | Checked | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | Answer 1 | Parasha source 1 | child | 3 | yes | Notes for explanation on record 1. |
| Question 2 | Answer 2 | Parasha source 2 | youth | 7 | no | Notes for explanation on record 2. |
| Question 3 | Answer 3 | Parasha source 3 | adult | 11 | yes | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts quiz rows and households.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Answer, Parasha source, Age, Points, Checked, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Torahquiz does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `torah_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Answer** falls due.
- Let two people edit the same Torahquiz row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

