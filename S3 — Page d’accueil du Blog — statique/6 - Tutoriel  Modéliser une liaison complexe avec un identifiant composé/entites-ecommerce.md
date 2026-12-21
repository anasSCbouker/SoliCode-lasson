# Transform MCD to MLD (N–N)

## 1. The Problem

- One article can have many tags.
- One tag can be in many articles.

This is a Many-to-Many (N–N) relationship.

## 2. The WRONG Way ❌

- Add `id_tag (FK)` to ARTICLE: an article can only have one tag.
- Add `id_article (FK)` to TAG: a tag can only have one article.

## 3. The CORRECT Way ✅

Create a bridge table called ARTICLE_TAG.

### ARTICLE

| id_article (PK) | titre_article |
|---|---|
| 1 | Learn HTML |
| 2 | Learn CSS |

### TAG

| id_tag (PK) | nom_tag |
|---|---|
| 10 | HTML |
| 20 | CSS |

### ARTICLE_TAG

| id_article (PK, FK) | id_tag (PK, FK) |
|---|---|
| 1 | 10 |
| 1 | 20 |
| 2 | 10 |

## 4. Composite Primary Key

- Both IDs are Foreign Keys (FK).
- Together they make one Primary Key (PK).
- Each ID can repeat, but the same pair cannot repeat.

## 5. Complete MLD

| Table | Columns |
|---|---|
| VILLE | id_ville (PK), nom_ville |
| AUTEUR | id_auteur (PK), nom_auteur, prenom_auteur, email_auteur, id_ville (FK) |
| CATEGORIE | id_categorie (PK), nom_categorie |
| TAG | id_tag (PK), nom_tag |
| ARTICLE | id_article (PK), titre_article, contenu_article, date_publication, statut_article, image_article, id_auteur (FK), id_categorie (FK) |
| ARTICLE_TAG | id_article (PK, FK), id_tag (PK, FK) |

## 6. Summary

- Entity → Create a table with a PK.
- 1–N → Add a FK to the many side.
- N–N → Create a bridge table with both IDs (PK, FK).