# Readme

## Cyrillic issue
https://github.com/symfony/symfony/issues/23305#issuecomment-311312287

## Déploiement (Kubernetes)

Providr tourne sur le cluster décrit par [mikaelcom/k8s](https://github.com/mikaelcom/k8s)
(`apps/providr/`). La CI (`.github/workflows/image.yml`) publie `ghcr.io/mikaelcom/providr` :

| Geste | Effet |
|---|---|
| Fusion sur `develop` | Image `develop-<date>-<heure>-<sha>`, déployée en staging |
| Tag `vX.Y.Z` (ou `X.Y.Z`) | Image `X.Y.Z`, déployée en prod |

Tout ce qui concerne l'image est dans `.docker/prod/` : Dockerfile, réglages PHP et Apache,
migration (`migrate.sh`), essai (`smoke.sh`) et liste des variables d'environnement (`build.env`,
valeurs factices). Le développement local ne change pas (`docker-compose.yml`, `.docker/Dockerfile`).

Essayer l'image en local :

```sh
docker build -f .docker/prod/Dockerfile -t providr:local . && .docker/prod/smoke.sh providr:local
```
