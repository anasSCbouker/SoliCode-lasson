# MLD — SoliCode Log

Database structure based on the JSON files in `data/`.

## Keys

- PK: Primary Key.
- FK: Foreign Key.
- 1–N: One to many.
- N–N: Many to many.

## Tables

```text
FEATURES (id PK, icon, label)

FAQS (id PK, question, answer)

DAY_GROUPS (id PK, name)

SCHEDULES (id PK, name, time, is_break, day_group_id FK)

HOLIDAY_TYPES (id PK, name)

HOLIDAYS (id PK, name, days, date, type_id FK)

GUIDE_MODULES (id PK, title, description)

GUIDE_TAGS (id PK, tag_name)

MODULE_TAG (module_id PK/FK, tag_id PK/FK)
```

## Relationships

### 1. DAY_GROUPS — SCHEDULES (1–N)

One day group has many schedules.

**DAY_GROUPS**

| id (PK) | name |
|---|---|
| 1 | mon_thu |
| 2 | friday |

**SCHEDULES**

| id (PK) | time | day_group_id (FK) |
|---|---|---|
| 1 | 09:00 - 11:00 | 1 |
| 2 | 14:00 - 17:00 | 1 |
| 3 | 09:00 - 12:00 | 2 |

### 2. HOLIDAY_TYPES — HOLIDAYS (1–N)

One holiday type has many holidays.

**HOLIDAY_TYPES**

| id (PK) | name |
|---|---|
| 1 | national |
| 2 | religious |

**HOLIDAYS**

| id (PK) | name | type_id (FK) |
|---|---|---|
| 1 | Throne Day | 1 |
| 2 | Independence Day | 1 |
| 3 | Eid al-Fitr | 2 |

### 3. GUIDE_MODULES — GUIDE_TAGS (N–N)

One module has many tags, and one tag can belong to many modules.

**GUIDE_MODULES**

| id (PK) | title |
|---|---|
| 1 | Frontend |
| 2 | Backend |

**GUIDE_TAGS**

| id (PK) | tag_name |
|---|---|
| 1 | HTML |
| 3 | JavaScript |
| 5 | PHP |

**MODULE_TAG**

| module_id (PK/FK) | tag_id (PK/FK) |
|---|---|
| 1 | 1 |
| 1 | 3 |
| 2 | 3 |
| 2 | 5 |

Result:

| Module | Tags |
|---|---|
| Frontend | HTML, JavaScript |
| Backend | JavaScript, PHP |

JavaScript belongs to both modules but is stored only once in GUIDE_TAGS.

MODULE_TAG connects the two tables.

```text
GUIDE_MODULES  1 --- N  MODULE_TAG  N --- 1  GUIDE_TAGS
```

The primary key of MODULE_TAG is the combination of module_id and tag_id.

## JSON Sources

| JSON file | Tables |
|---|---|
| features.json | FEATURES |
| faq.json | FAQS |
| schedule.json | DAY_GROUPS, SCHEDULES |
| holidays.json | HOLIDAY_TYPES, HOLIDAYS |
| guide.json | GUIDE_MODULES, GUIDE_TAGS, MODULE_TAG |

Note: The tables in the examples show only some rows and columns to explain the relationships.
