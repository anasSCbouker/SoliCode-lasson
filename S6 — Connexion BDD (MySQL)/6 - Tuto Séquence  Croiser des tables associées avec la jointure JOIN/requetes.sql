USE blog_n1;

SELECT
    a.*,
    c.libelle AS categorie_libelle,
    c.couleur AS categorie_couleur
FROM articles AS a
JOIN categories AS c ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;