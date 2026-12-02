# Blog Tables with Foreign Keys

## Goal

This document connects the Blog tables with Foreign Keys.

The tables were created in the previous lesson.

They already contain their Primary Keys.

This lesson adds the Foreign Keys required by the three one-to-many relationships.

## Primary Key

A Primary Key uniquely identifies each row in its table.

It is marked with:

```text
(PK)
```

Example:

```text
id_ville (PK)
```

## Foreign Key

A Foreign Key stores the Primary Key of another table.

It creates a link between two tables.

It is marked with:

```text
(FK)
```

Example:

```text
id_ville (FK)
```

## Relationship Rules

The Blog contains three one-to-many relationships:

| Relationship | Meaning | Foreign Key Location |
|---|---|---|
| VILLE and AUTEUR | One city can contain many authors | `id_ville (FK)` in `AUTEUR` |
| AUTEUR and ARTICLE | One author can write many articles | `id_auteur (FK)` in `ARTICLE` |
| CATEGORIE and ARTICLE | One category can contain many articles | `id_categorie (FK)` in `ARTICLE` |

## VILLE and AUTEUR

One city can contain many authors.

Each author belongs to one city.

The Primary Key of `VILLE` is:

```text
id_ville (PK)
```

It is copied into `AUTEUR` as:

```text
id_ville (FK)
```

The Foreign Key connects every author to a city.

## AUTEUR and ARTICLE

One author can write many articles.

Each article has one author.

The Primary Key of `AUTEUR` is:

```text
id_auteur (PK)
```

It is copied into `ARTICLE` as:

```text
id_auteur (FK)
```

The Foreign Key connects every article to its author.

## CATEGORIE and ARTICLE

One category can contain many articles.

Each article belongs to one category.

The Primary Key of `CATEGORIE` is:

```text
id_categorie (PK)
```

It is copied into `ARTICLE` as:

```text
id_categorie (FK)
```

The Foreign Key connects every article to its category.

## Final MLD

### VILLE Table

```text
Table: VILLE
------------
id_ville (PK)
nom_ville
```

The `VILLE` table does not receive a Foreign Key.

### AUTEUR Table

```text
Table: AUTEUR
-------------
id_auteur (PK)
nom_auteur
prenom_auteur
email_auteur
id_ville (FK)
```

The `id_ville` Foreign Key connects an author to a city.

### CATEGORIE Table

```text
Table: CATEGORIE
----------------
id_categorie (PK)
nom_categorie
```

The `CATEGORIE` table does not receive a Foreign Key.

### ARTICLE Table

```text
Table: ARTICLE
--------------
id_article (PK)
titre_article
contenu_article
date_publication
statut_article
image_article
id_auteur (FK)
id_categorie (FK)
```

The `id_auteur` Foreign Key connects an article to its author.

The `id_categorie` Foreign Key connects an article to its category.

## Complete Structure

```text
VILLE
-----
id_ville (PK)
nom_ville

AUTEUR
------
id_auteur (PK)
nom_auteur
prenom_auteur
email_auteur
id_ville (FK)

CATEGORIE
---------
id_categorie (PK)
nom_categorie

ARTICLE
-------
id_article (PK)
titre_article
contenu_article
date_publication
statut_article
image_article
id_auteur (FK)
id_categorie (FK)
```

## Key Migrations

```text
VILLE.id_ville (PK)
        ↓
AUTEUR.id_ville (FK)
```

```text
AUTEUR.id_auteur (PK)
        ↓
ARTICLE.id_auteur (FK)
```

```text
CATEGORIE.id_categorie (PK)
        ↓
ARTICLE.id_categorie (FK)
```

## Validation

The `AUTEUR` table contains:

```text
id_ville (FK)
```

The `ARTICLE` table contains:

```text
id_auteur (FK)
id_categorie (FK)
```

The `VILLE` table contains no Foreign Key.

The `CATEGORIE` table contains no Foreign Key.

Every table keeps its original Primary Key.

No new table is created for these relationships.

## Summary

A Foreign Key connects two tables.

The Foreign Key contains the Primary Key value of another table.

`AUTEUR.id_ville` connects authors to cities.

`ARTICLE.id_auteur` connects articles to authors.

`ARTICLE.id_categorie` connects articles to categories.

The Foreign Keys create links without duplicating complete city, author, or category information.

## Glossary

### Primary Key

A column that uniquely identifies every row in its table.

### Foreign Key

A column that contains the Primary Key value of another table.

### One-to-Many Relationship

A relationship where one record can be connected to many other records.

### Identifier Migration

The process of copying a Primary Key into another table as a Foreign Key.