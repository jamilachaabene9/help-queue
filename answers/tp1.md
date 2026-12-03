TP n°1 
exercice 1 : 
 Question 1 :
.env : contient des informations de configuration propres à l'environnement local, qui peuvent inclure des mots de passe et des  cléssecrètes.

vendor/ :  contient les dépendances installées par Composer. Elles peuvent être réinstallées à partir de composer.json et composer.lock. 

Exercice 2 : 

La route / affiche la vue welcome :  (  Route::get('/', function () {
    return view('welcome');)

 DB_CONNECTION
La valeur est sqlite.

 Nombre de migrations : 3 migrations

Champs Fillable de User.php : le nom n email et mot de passe (#[Fillable(['name', 'email', 'password'])])
