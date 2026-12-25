# MLD — SoliCode Log

Database structure based on the JSON files in the `data/` folder.

## Keys

- PK: Primary Key
- FK: Foreign Key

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

```text
DAY_GROUPS   1 --- N SCHEDULES

HOLIDAY_TYPES 1 --- N HOLIDAYS

GUIDE_MODULES N --- N GUIDE_TAGS
              (MODULE_TAG)
```


## JSON Files

| JSON file | Tables |
|---|---|
| features.json | FEATURES |
| faq.json | FAQS |
| schedule.json | DAY_GROUPS, SCHEDULES |
| holidays.json | HOLIDAY_TYPES, HOLIDAYS |
| guide.json | GUIDE_MODULES, GUIDE_TAGS, MODULE_TAG |
