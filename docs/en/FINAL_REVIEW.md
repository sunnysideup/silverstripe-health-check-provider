# Final review

No SS5 leftovers or `SSU RECTOR` markers were found, and no fixes were needed.

## ⚠️ Upgrade work still to do
- `composer.json`: only `silverstripe/framework ^6.0` is required, but the code also uses `silverstripe/admin`, `silverstripe/cms`, `silverstripe/versioned`, `silverstripe/errorpage` and `silverstripe/asset-admin`. Consider requiring them (or guarding the code) once confirmed against SS6 releases.
- `src/Checks/Content/PageEditsInLastYear.php`: raw `SiteTree_Versions` SQL; verify it still works in SS6.

## 🚨 Security issues needing a human
- `src/Model/HealthCheckProvider.php`: `LiteralField` outputs JSON data unescaped in the CMS; low risk because the data is generated server-side.
- `src/Control/HealthCheckController.php`: `HealthCheckProviderSecurity` records are created for each unauthenticated request (key and IP taken from request headers). This is by design, but it lets anyone fill the table.
