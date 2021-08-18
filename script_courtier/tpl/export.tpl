<p class="text">
  Pour transférer nos leads vers votre logiciel de traitement, deux possibilités s'offrent à vous :
  <br />
  &bull; via un <strong>lien personnalisé</strong>, généré par notre système (<ins>fortement conseillé</ins>)
  <br />
  &bull; via un <strong>webservice</strong> (nous contacter pour plus de détails)

  <br /><br />
  Dans les deux cas, pour récupérer ces leads, nous avons mise à votre disposition plusieurs structures de données :
  <br />
  &bull; format <abbr title="Comma Separated Values">csv</abbr> - un fichier texte dont les valeurs sont séparés par point-virgule (;) avec en première ligne le nom des champs
  <br />
  &bull; format <abbr title="Extensible Markup Language">xml</abbr> - un fichier texte dont les champs et leurs valeurs sont entourés par des cheverons "&lt;" et "&gt;" (balises)
  <br />
  &bull; format <abbr title="JavaScript Object Notation">json</abbr> - un fichier texte dont les données sont classés dans un tableau contenant l'ensemble de paires nom:valeur

  <br /><br />
  L'accès au module d'exportation est régis par une clé unique et l'activité est monitorisée. Votre clé unique est : <strong><ins>{{token}}</ins></strong>. A fin d'optimiser les resources de notre serveur l'opération d'export ne peut s'effectuer qu'une fois toutes les 2 minutes. Vous pouvez donc programmer un <abbr title="c'est un programme qui permet d'exécuter automatiquement des scripts, des commandes ou des logiciels à une date et une heure spécifiées à l'avance, ou selon un cycle prédéfini.">CRON</abbr> avec cette caractéristique. Pour éviter le délais trop long du processus d'exportation, le nombre des leads éxportés à la fois est réduit à 5000. Pour des plus grosses listes veuillez nous contacter.

  <br /><br />
  Ci-dessous vous trouvez les paramètres que vous pouvez utiliser avec la méthode "_GET" pour personnaliser l'url d'export :
  <br />
  &bull; url racine : {{http_autofull}}export.php
  <br />
  &bull; variable requise : token={{token}} - clé unique d'authentification
  <br />
  &bull; en option : format=xml - format de sortie des données (si cette variable n'est pas renseignée le format par défaut est appliqué)
  <br />
  &bull; en option : date=<em>aaaa-mm-jj</em> - concerne les leads reçus pour une date spécifique - ex: {{Y-m-d}}
  <br />
  &bull; en option : date=<em>aaaa-mm</em> - concerne les leads reçus durant un mois donnée - ex: {{Y-m}}
  <br />
  Par défaut et pour une meilleure performance, si la variable "date" n'est pas renseignée, seuls les leads pas encore distribués seront exportés.

  <br /><br />
  Exemples de lien pérsonalisé :
  <br />
  <a href="{{http_autofull}}export-{{token}}.csv">{{http_autofull}}export-{{token}}.csv</a> - (<ins>lien conseillé</ins>) concerne tous les leads pas encore exportés, format par défaut csv
  <br />
  <a href="{{http_autofull}}export-{{token}}.json">{{http_autofull}}export-{{token}}.json</a> - les données seront exportés en format json
  <br />
  <a href="{{http_autofull}}export-{{token}}.csv?date={{Y-m-d}}">{{http_autofull}}export-{{token}}.csv?date={{Y-m-d}}</a> - concerne tous les leads du {{strftime Y-m-d}}
  <br />
  <a href="{{http_autofull}}export-{{token}}.csv?date={{Y-m}}">{{http_autofull}}export-{{token}}.csv?date={{Y-m}}</a> - concerne tous les leads du mois de {{strftime Y-m}}
  <br />
  <a href="{{http_autofull}}export-{{token}}.xml?date={{Y-m-d}}">{{http_autofull}}export-{{token}}.xml?date={{Y-m-d}}</a> - tous les leads du {{strftime Y-m-d}} seront exportés en format xml

  <br /><br />
  Pour une raison ou une autre des "erreurs" peuvent apparaitre pendant l'export des données. Voici quelques causes et solutions :
  <br />
  &bull; erreur 404 - maintenance hébérgeur en cours, url racine incorrect
  <br />
  &bull; erreur 403 - compte désactivé, clé unique d'authentification incorrecte
  <br />
  &bull; erreur 401 - export des données non autorisé, export inférieur à deux minutes, "date" de future demandée
  <br />
  &bull; réponse "empty" - si le champ "date" n'est pas renseigné seuls les leads pas encore exportés sont concernés, de même pour la date hors période et pas de leads trouvés
  <br />
  &bull; caractéres spéciaux illisibles - l'encodage des données utilisé par notre système est UTF-8, celui des fichiers est UTF-8 sans BOOM, vérifiéz de ce côté
  <br />
  &bull; structure json corrompue - malgré nos efforts de contrôler en amont les valeurs des champs, c'est rare que des caractéres invisibles s'échapent pour créer des problèmes
  <br />
  &bull; structure xml différente d'un lead à un autre - a fin d'optimiser la quantité des données transmise les champs nuls ne sont pas exportés
  <br />
  &bull; format csv et champs décallés - souvent la cause c'est le caractére de séparation des colonnes point-virgule (;)
  <br />
  &bull; cohérence nom des champs ou valeurs - il se peut que nos webservices ne sont plus synchronisés ou qu'une mise à jour à était effectué, contactez-nous immédiatement
  <br />
  N'hésitez pas à nous signaler rapidement, toute erreur ou dysfonctionnement que vous rencontrerais.
</p>
