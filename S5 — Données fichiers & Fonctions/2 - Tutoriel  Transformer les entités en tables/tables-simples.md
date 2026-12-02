# Simple Blog Tables

## Goal

This document converts the Blog entities from the MCD into simple MLD tables.

Each entity becomes a table.

Each attribute becomes a column.

Each unique identifier becomes a Primary Key.

No Foreign Keys are added at this stage.

## Transformation Rules

| MCD Element | MLD Element |
|---|---|
| Entity | Table |
| Attribute | Column |
| Unique identifier | Primary Key `(PK)` |

## VILLE Table

```text
Table: VILLE
------------
id_ville (PK)
nom_ville
```

The `VILLE` entity becomes the `VILLE` table.

The `id_ville` identifier becomes the Primary Key.

The `nom_ville` attribute becomes a normal column.

## AUTEUR Table

```text
Table: AUTEUR
-------------
id_auteur (PK)
nom_auteur
prenom_auteur
email_auteur
```

The `AUTEUR` entity becomes the `AUTEUR` table.

The `id_auteur` identifier becomes the Primary Key.

The other attributes become normal columns.

## CATEGORIE Table

```text
Table: CATEGORIE
----------------
id_categorie (PK)
nom_categorie
```

The `CATEGORIE` entity becomes the `CATEGORIE` table.

The `id_categorie` identifier becomes the Primary Key.

The `nom_categorie` attribute becomes a normal column.

## ARTICLE Table

```text
Table: ARTICLE
--------------
id_article (PK)
titre_article
contenu_article
date_publication
statut_article
image_article
```

The `ARTICLE` entity becomes the `ARTICLE` table.

The `id_article` identifier becomes the Primary Key.

The other attributes become normal columns.

## Complete MLD Result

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
```

## Validation

The MLD contains four separate tables:

1. `VILLE`
2. `AUTEUR`
3. `CATEGORIE`
4. `ARTICLE`

Every original attribute is present.

Every table has one Primary Key.

No Foreign Key is present.

No relationship is added at this stage.

## Summary

Each MCD entity becomes one MLD table.

Each entity attribute becomes one table column.

Each unique identifier becomes a Primary Key.

The Primary Key identifies each row with a unique value.

The tables are still independent.

They will be connected with Foreign Keys in the next lesson.

## Glossary

### MCD

A conceptual representation of the project data.

### MLD

A logical representation of data using relational tables.

### Table

A structure that stores data in rows and columns.

### Column

A field that stores one type of information.

### Primary Key

A column that uniquely identifies every row in a table.

### Foreign Key

A column that connects one table to another table.

Foreign Keys are not added in this lesson.