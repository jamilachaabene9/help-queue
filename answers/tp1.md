TP 1 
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
exercice 7: 
question 5: La table contient 7 colonnes : id, name, topic, description, status, created_at et updated_at. Les colonnes created_at et updated_at sont créées automatiquement grâce à la ligne $table->timestamps();
exercice 8 : 
question 6 :   Error  Class "Ticket" not found.
exercice 9 :
question 7: Mon ticket porte le numéro 4 parce qu'il a été créé après les trois premiers tickets. La méthode orderBy('created_at') affiche les tickets dans l'ordre chronologique de leur création
Questions de fin de TP : 
Question 1 :
La requête passe d'abord par routes/web.php, qui identifie la route /tickets. Ensuite, elle appelle la méthode index() du TicketController. Le contrôleur utilise le modèle Ticket pour récupérer les données de la base de données, puis transmet ces données à la vue resources/views/tickets/index.blade.php, qui affiche les tickets avec le layout resources/views/layouts/app.blade.php
Question 2 : 
Une migration permet de créer et de modifier la structure de la base de données avec du code. Elle est préférable à une création manuelle parce qu'elle permet de reproduire les mêmes modifications sur plusieurs ordinateurs, de garder un historique et de partager facilement la structure de la base de données
Question 3 :
La commande échouait parce que Laravel n'autorisait pas l'affectation massive des champs du modèle Ticket. L'ajout de $fillable permet de définir les champs autorisés à être remplis lors de l'utilisation de Ticket::create()
