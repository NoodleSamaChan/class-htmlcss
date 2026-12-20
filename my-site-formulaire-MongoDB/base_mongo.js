//1. Création de la base de données
use livredor

//2. Création de la collection (l'équivalent d'une table en SQL)
db.createCollection("livre")

//3. Configuration de la collection pour définir ce qui est autorisé dans chaque champ
db.runCommand({
    //collMod permet de modifier une collection qui existe
  collMod: "livre",
  validator: { $jsonSchema: {
    bsonType: "object",
    //Nous écrivons quels champs sont obligatoires, comme la mention NOT NULL de SQL
    required: ["nom", "email", "retours"],
    //Enfin, ici nous pouvons essayer de recréer les valeurs que nous avons rentrées à la main dans MySQL
    properties: {
      nom:        { bsonType: "string", maxLength: 50 },
      email:      { bsonType: "string", maxLength: 150 },
      calendrier: { bsonType: "string", pattern: "^[0-9]{4}-[0-9]{2}-[0-9]{2}$" },
      //enum nous permet de lister les seules valeurs acceptables
      aime:       { bsonType: "array", items: { enum: ["okami", "akita", "chiens", "chats"] } },
      retours:    { bsonType: "string" },
      revenir:    { enum: ["oui", "bien", "plaisir"] }
    }
  }}
})

//4. Je crée un administrateur, avant d'activer l'authentification
use admin
db.createUser({ user: "admin", pwd: passwordPrompt(), roles: ["root"] })
use livredor

//5. Je crée un rôle sur mesure pour retrouver les droits de l'utilisateur que j'ai créé dans MySQL
db.createRole({
    //Je donne un nom au rôle
  role: "lireEtAjouter",
  //Je spécifie à quelles ressources il a accès, ainsi que ses droits exacts
  privileges: [{ resource: { db: "livredor", collection: "livre" }, actions: ["find", "insert"] }],
  roles: []
})
//Ici, je crée mon utilisateur et je lui assigne le rôle que j'ai configuré
db.createUser({ user: "okami", pwd: passwordPrompt(), roles: ["lireEtAjouter"] })

//6. Je teste la validation : ce document doit être refusé
db.livre.insertOne({ nom: 42 })

//7. Je vérifie le contenu de la collection une fois le formulaire utilisé
db.livre.find()