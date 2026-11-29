# Upgrade to Silverstripe CMS 6

## Requirements

### ⚠️ BREAKING CHANGE: Silverstripe 4 and 5 no longer supported
- Change the `silverstripe/framework` constraint from `^4.0 || ^5.0` to `^6.0`.
- Projects still on SS4 or SS5 must stay on the previous module release.

**🚨 CRITICAL REVIEW REQUIRED: incomplete `composer.json` dependencies.** Only `silverstripe/framework` is required, but the code also uses `silverstripe/admin`, `silverstripe/cms`, `silverstripe/versioned`, `silverstripe/errorpage` and `silverstripe/asset-admin`. Either add them to `require` (after confirming SS6-compatible releases exist) or guard the code that uses them.

## API changes

### ⚠️ BREAKING CHANGE: `DevBuild` check uses the new `DbBuild` command
File: `src/Checks/Database/DevBuild.php`

- Replace `SilverStripe\ORM\DatabaseAdmin` with `SilverStripe\Dev\Command\DbBuild`.
- `doBuild()` now takes a `PolyOutput` as its first argument instead of a boolean. The check creates one backed by a `BufferedOutput`:
  `new PolyOutput(PolyOutput::FORMAT_ANSI, PolyOutput::VERBOSITY_NORMAL, false, new BufferedOutput())`.
- If you subclass `DevBuild` or call `DatabaseAdmin::doBuild()` in your own checks, make the same change.

**🚨 CRITICAL REVIEW REQUIRED: verify the `doBuild($output, false, false)` call.** The remaining two boolean arguments were carried over unchanged from SS5. Confirm they still match the `DbBuild::doBuild()` signature and meaning in SS6 (quiet / populate flags). Also note the build output is written to a buffer that is never read, so build messages are discarded.

### ⚠️ BREAKING CHANGE: `SS_List` namespace moved
File: `src/Checks/HealthCheckItemRunner.php`

- Replace `SilverStripe\ORM\SS_List` with `SilverStripe\Model\List\SS_List` in any custom checks or type hints.

## Items needing manual follow-up

**🚨 CRITICAL REVIEW REQUIRED: `PageEditsInLastYear` uses raw SQL.** `src/Checks/Content/PageEditsInLastYear.php` queries `SiteTree_Versions` directly. Verify the table and columns still exist and behave the same in SS6, or rewrite it with the ORM.

**🚨 CRITICAL REVIEW REQUIRED (security): unescaped JSON in the CMS.** `src/Model/HealthCheckProvider.php` outputs JSON through a `LiteralField` without escaping. Risk is low because the data is generated server-side, but escape it if any check output can contain user input.

**🚨 CRITICAL REVIEW REQUIRED (security): table growth from unauthenticated requests.** `src/Control/HealthCheckController.php` creates a `HealthCheckProviderSecurity` record for every unauthenticated request (key and IP are taken from request headers). This is by design, but anyone can fill the table. Consider rate limiting or a cleanup task.

## Other

- `.agents/` is now git-ignored.
- `docs/en/FINAL_REVIEW.md` was added with the upgrade review notes. Its findings are included above.
