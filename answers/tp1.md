TP n°1 
exercice 1 : 
 Question 1 :
.env : contient des informations de configuration propres à l'environnement local, qui peuvent inclure des mots de passe et des  cléssecrètes.

vendor/ :  contient les dépendances installées par Composer. Elles peuvent être réinstallées à partir de composer.json et composer.lock. 

Exercice 2 : 

La route : Route::get('/', function () {
    return view('welcome');
}) 
 affiche la vue welcome 

 DB_CONNECTION
La valeur est sqlite.

 Nombre de migrations : 3 migrations

Champs Fillable de User.php : name , email et passeword

exercice 3 : 
question 2 : On obtient une erreur 404 Not Found parce que l'adresse /helo ne correspond à aucune route définie dans le fichier routes/web.php 

exercice 4:
question 3  : La deuxième adresse ne fonctionne pas parce que la route /hello/{name} accepte un seul paramètre après /hello. L'adresse /hello/a/b contient deux segments.

exercice 5: 
question 4: j'ai vu que que Blade affiche le contenu comme du texte échappé donc Le contenu transmis dans {{ }} est échappé par Blade. Les balises HTML saisies par l'utilisateur ne sont donc pas exécutées comme du code HTML. Cela permet notamment de limiter les risques d'injection HTML