# Complete Blog MLD

## Objective

This document presents the complete Logical Data Model of the Blog application.

The model contains six tables.

It includes:

- Primary keys.
- Foreign keys.
- One-to-many relationships.
- A many-to-many relationship.
- A junction table.
- A composite primary key.

## Transformation Rules

### Entity to Table

Each MCD entity becomes a table.

The entity identifier becomes the primary key of the table.

Example:

```text
Entity: TAG

Table: TAG
id_tag (PK)
nom_tag
```

### One-to-Many Relationship

The primary key of the parent table is copied into the related table.

The copied column becomes a foreign key.

Examples:

- `id_ville` is added to `AUTEUR`.
- `id_auteur` is added to `ARTICLE`.
- `id_categorie` is added to `ARTICLE`.

### Many-to-Many Relationship

A many-to-many relationship cannot be represented by adding one foreign key to only one table.

A new junction table is required.

The relationship between `ARTICLE` and `TAG` creates the `ARTICLE_TAG` table.

This table receives:

- `id_article` from `ARTICLE`.
- `id_tag` from `TAG`.

Both columns are foreign keys.

Together, they also form a composite primary key.

## Complete Table Structure

### Table: VILLE

| Column | Key |
|---|---|
| id_ville | PK |
| nom_ville | — |

### Table: AUTEUR

| Column | Key |
|---|---|
| id_auteur | PK |
| nom_auteur | — |
| prenom_auteur | — |
| email_auteur | — |
| id_ville | FK |

### Table: CATEGORIE

| Column | Key |
|---|---|
| id_categorie | PK |
| nom_categorie | — |

### Table: TAG

| Column | Key |
|---|---|
| id_tag | PK |
| nom_tag | — |

### Table: ARTICLE

| Column | Key |
|---|---|
| id_article | PK |
| titre_article | — |
| contenu_article | — |
| date_publication | — |
| statut_article | — |
| image_article | — |
| id_auteur | FK |
| id_categorie | FK |

### Table: ARTICLE_TAG

| Column | Key |
|---|---|
| id_article | PK, FK |
| id_tag | PK, FK |

## Relationships

### VILLE and AUTEUR

One city can contain many authors.

Each author belongs to one city.

```text
VILLE.id_ville
        ↓
AUTEUR.id_ville
```

### AUTEUR and ARTICLE

One author can write many articles.

Each article has one author.

```text
AUTEUR.id_auteur
         ↓
ARTICLE.id_auteur
```

### CATEGORIE and ARTICLE

One category can contain many articles.

Each article belongs to one category.

```text
CATEGORIE.id_categorie
            ↓
ARTICLE.id_categorie
```

### ARTICLE and TAG

One article can have many tags.

One tag can be used by many articles.

The `ARTICLE_TAG` table connects them.

```text
ARTICLE.id_article
         ↓
ARTICLE_TAG.id_article

TAG.id_tag
    ↓
ARTICLE_TAG.id_tag
```

## Composite Primary Key

The primary key of `ARTICLE_TAG` contains two columns:

```text
id_article + id_tag
```

This combination must be unique.

Example of valid rows:

| id_article | id_tag |
|---|---|
| 1 | 1 |
| 1 | 2 |
| 2 | 1 |

The combination `1 + 1` cannot appear twice.

This prevents the same tag from being assigned twice to the same article.

## Final Validation

- The model contains exactly six tables.
- Every table has a primary key.
- `AUTEUR` contains `id_ville` as a foreign key.
- `ARTICLE` contains `id_auteur` as a foreign key.
- `ARTICLE` contains `id_categorie` as a foreign key.
- `TAG` contains `id_tag` as its primary key.
- `ARTICLE_TAG` is the junction table.
- `ARTICLE_TAG` contains two foreign keys.
- The two foreign keys form a composite primary key.
- No SQL code is required in this lesson.

## Summary

The complete MLD uses three transformation rules:

1. An entity becomes a table with a primary key.
2. A one-to-many relationship creates a foreign key.
3. A many-to-many relationship creates a junction table.

The Blog data model is now ready for SQL table creation.