# GitHub Smoke Laravel/PHP App

Purpose: small deployment smoke test for the Frajomida Laravel/PHP path.

This is not a full Laravel framework project. It is a test harness that:
- triggers Laravel detection (`artisan` exists)
- has a `public/index.php` web root
- supports deployment commands used by the platform (`composer install`, `artisan migrate`, `artisan db:seed`, `artisan tinker`)

## Why this is useful

Use this repo to test deployment behavior (routing, compose generation, composer step, migration orchestration) without pulling a full Laravel dependency graph.

## Files

- `artisan`: command shim for migrate/seed/tinker
- `composer.json`: minimal composer project (fast install)
- `public/index.php`: runtime page used by web container
- `.env.example`: sample environment values used by detection logic

## Quick local ZIP creation

PowerShell:

```powershell
Compress-Archive -Path .\* -DestinationPath .\github-smoke-laravel-php.zip -Force
```

## Expected deploy behavior

- Composer step should succeed.
- `php artisan migrate --force` should exit `0`.
- Tenant URL should return HTTP 200 with a simple page.

## Push to GitHub

1. Create an empty repository in your GitHub account.
2. Copy this folder into that repo.
3. Commit and push.
4. Share the GitHub URL for deployment testing.
