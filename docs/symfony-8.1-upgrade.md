# Symfony 8.1 upgrade

The application runs on Symfony 8.1 and PHP 8.4, with DoctrineBundle 3, ORM 3, DBAL 4 and Foundry 2. Composer only accepts stable releases. Symfony UX packages keep their independent versioning.

## PHP fixtures

Alice and the YAML fixtures have been replaced by `App\Fixtures\Story\DevelopmentStory`, loaded through DoctrineFixturesBundle. The six factories live in `fixtures/Factory` and are shared by development scenarios and integration tests. The `App\Fixtures\` namespace belongs to `autoload-dev`, so these classes and their dependencies are excluded from production installations.

Load development data with `make fixture`, or run:

```sh
bin/php bin/console doctrine:fixtures:load
```

This purges the target database. The `make db:test` target and CI use the same command with `--env=test`. Integration tests keep their own isolated data through Foundry's database reset mechanism.

Foundry factories now return entities directly, with PHP 8.4 lazy object auto-refresh. Do not use `_real()` or manually add a factory-created entity to the inverse collection: Foundry synchronizes those relationships.

## Database migration

`Version20261025120000` removes the old `(DC2Type:date_immutable)` and `(DC2Type:datetime_immutable)` column comments, which DBAL 4 no longer uses. It preserves the SQL column types, nullability and stored values, and its rollback restores those comments. MySQL executes these schema changes outside a transaction.

The production entrypoint still backs up the database before pending migrations when `BACKUP_DIR` is configured. Its readiness check now uses `dbal:run-sql`, replacing the removed `doctrine:query:sql` command.

## Runtime and deployment

Symfony Runtime natively supports FrankenPHP workers. The old `runtime/frankenphp-symfony` dependency is removed, and production uses `Symfony\Component\Runtime\SymfonyRuntime` with `FRANKENPHP_CONFIG="worker ./public/index.php"`.

Rebuild the PHP image when deploying. The production image discards build-context Symfony caches so it cannot reuse old containers or Doctrine metadata. The release workflow pins PHP 8.4 and installs production dependencies with `APP_ENV=prod` and `APP_DEBUG=0`.

## Validation

```sh
bin/php bin/phpunit --no-coverage --no-logging --display-deprecations --fail-on-warning
bin/php vendor/bin/phpstan analyse -n src fixtures --no-progress
bin/php vendor/bin/rector process src -n --dry-run --no-progress-bar
bin/php php-cs-fixer fix --using-cache=no --dry-run --diff -n
bin/php bin/console doctrine:schema:validate --env=test
```

The fixture integration tests check cash flows per account, the savings envelope, equal timestamps, periodic-entry failure isolation and repeat-run behavior.
