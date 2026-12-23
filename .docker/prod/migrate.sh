#!/bin/sh
# Prépare le volume et la base avant chaque déploiement (Job Kubernetes « migrate »).
set -eu
cd /var/www/html

# Dossiers du volume, montés ensuite un par un (subPath) dans web et worker.
if [ -n "${FILES_DIR:-}" ]; then
  mkdir -p "$FILES_DIR/wsdls" "$FILES_DIR/uploads" "$FILES_DIR/sessions"
fi

# Les migrations du dépôt ne font que modifier un schéma existant. Sur une base vide (nouvel
# environnement), on crée le schéma depuis les entités et on marque les migrations comme passées.
# Une base inaccessible fait échouer cette requête, donc le Job : jamais de création par erreur.
tables=$(php -r '
  $u = parse_url(getenv("DATABASE_URL"));
  $db = new PDO(
    sprintf("mysql:host=%s;port=%d;dbname=%s", $u["host"], $u["port"] ?? 3306, ltrim($u["path"], "/")),
    rawurldecode($u["user"]), rawurldecode($u["pass"] ?? ""), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );
  echo $db->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();
')
if [ "$tables" = 0 ]; then
  echo "Base vide : création du schéma."
  php bin/console doctrine:schema:create --no-interaction
  php bin/console doctrine:migrations:sync-metadata-storage --no-interaction
  php bin/console doctrine:migrations:version --add --all --no-interaction
fi
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
