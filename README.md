A demonstration of a DDEV DB image with data baked in. This is great for sites that have very large databases. The image may be used in CI for testing sites with data, and during development by developers and agents. Having the data baked in ensures that each worktree has a DB ready to go on each `ddev start`. Note that this repo contains Drupal just for demo purposes. The approach applis to any mysql/mariadb database.

- DB image building via daily Github Actions workflow: 
  - The [DB image](https://github.com/weitzman/dbimage/pkgs/container/dbimage%2Fdatabase), hosted by Github Container Registry. Uses same access control as the repo.
  - [Github Actions workflow](.github/workflows/database.yml)
  - [Dockerfile](.github/database-ddev/Dockerfile)
- Convenience commands for developers: [pulldb](.ddev/commands/host/pulldb), [resetdb](.ddev/commands/host/resetdb)
- Screenshots for environments where the site can't be opened in a browser (cloud sandboxes, CI): [shots](.ddev/commands/host/shots). For example, `ddev shots --login --mobile / /admin/content` writes full-page PNGs to `shots/`. Requires Playwright on the host.
- DDEV config that uses the built image: [config.yaml](.ddev/config.yaml)

Note that the [database.yml](.github/workflows/database.yml) in this repo fetches its DB dump from a Github release. A real site would fetch it from its hosting provider, S3, etc.
