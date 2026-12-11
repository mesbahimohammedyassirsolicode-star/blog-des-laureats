# Mission : verifier-avant-push

## But

Vérifier chaque fichier avec la checklist, montrer le résultat à Yaasir, et ne pousser qu'après son approbation explicite.

## Checklist de vérification

- Chaque fichier Markdown : français, UTF-8, moins de 150 lignes, pas de tableau, pas de case à cocher, liens relatifs uniquement.
- Aucune chaîne interdite : « Youssef », « Sara Benjelloun », « Karim Mansouri », « 30+ Lauréats », « 10 entretiens », « GO! » comme résultat affirmé.
- Aucun compteur inventé : ni nombre d'articles publiés, ni nombre de lauréats, ni résultat de test.
- Les 3 archétypes de personas ne contiennent ni âge, ni métier, ni citation inventée.
- Le PV et la rétrospective ne contiennent aucun résultat ni aucune décision.
- Comparer chaque fichier produit avec l'exemple correspondant dans `resources/examples/` : même structure, mêmes faits, aucune donnée ajoutée.

## Étapes

1. Appliquer la checklist à chacun des 13 fichiers, un par un. Corriger tout écart avant de continuer.
2. Montrer le résultat à Yaasir : liste des fichiers, nombres de lignes, écarts restants.
3. DEMANDER son approbation avant tout push (règle 02 : aucun commit ou push autonome).
4. Ne pousser sur la branche `sprint-0n1` qu'après son approbation explicite.
5. Après le push, vérifier le push en relisant un fichier sur GitHub.
6. Mettre à jour `.agents/resources/organisation-livrables.md` si un livrable a été créé, renommé ou déplacé.

## Si la vérification échoue

- Corriger le fichier en staging, puis refaire la checklist complète pour ce fichier.
- Ne jamais pousser un fichier qui échoue à la checklist.
