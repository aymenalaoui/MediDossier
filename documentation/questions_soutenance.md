# 15 questions possibles et réponses

1. **Quel est le but du projet ?** Centraliser les dossiers médicaux et les rendre accessibles rapidement et en sécurité.
2. **Pourquoi Laravel ?** Il fournit le routage, la validation, l’authentification et l’ORM, avec une structure claire.
3. **Qu’est-ce que MVC ?** Le modèle gère les données, la vue affiche, le contrôleur fait le lien.
4. **Qu’est-ce qu’une migration ?** Un fichier PHP qui crée ou modifie les tables, pour reconstruire la base à l’identique.
5. **Qu’est-ce qu’Eloquent ?** L’ORM de Laravel : chaque table correspond à une classe.
6. **Quelle différence entre hasOne et hasMany ?** Un patient a un seul dossier, mais plusieurs consultations.
7. **Comment protégez-vous les mots de passe ?** Ils sont hachés avec bcrypt, jamais enregistrés en clair.
8. **Qu’est-ce que la protection CSRF ?** Un jeton secret prouve que le formulaire vient bien de notre application.
9. **Comment évitez-vous les injections SQL ?** Eloquent utilise des requêtes préparées.
10. **Comment gérez-vous les rôles ?** Une table de permissions, des Gates Laravel et un middleware `can` sur les routes.
11. **Un médecin voit-il tous les patients ?** Non, seulement ceux qui ont une consultation avec lui.
12. **Une secrétaire peut-elle lire un diagnostic ?** Non, et l’administrateur ne peut pas lui accorder ce droit.
13. **Qu’est-ce que le MCT ?** Il décrit ce que fait le système : événements, opérations, résultats.
14. **Différence entre MCT et MOT ?** Le MCT dit quoi ; le MOT ajoute qui, où, quand et avec quels moyens.
15. **Et le MCTA ?** Il détaille la partie automatisée : entrées, traitements informatiques, sorties et interactions.
