# tl;dr

## Outstanding issues (Silverstripe 6 review)
- composer.json: only `silverstripe/framework` is required, but code also uses admin, cms, versioned, errorpage, asset-admin (minor).
- composer.json `suggest`: sunnysideup/test-email, silverstripe/externallinks, bringyourownideas/* (maintenance, composer-update-checker, composer-security-checker) left in suggest; SS6 compatibility not confirmed. Optional features (minor).
- src/Checks/Content/PageEditsInLastYear.php: raw `SiteTree_Versions` SQL, verify on SS6 (minor).
- src/Checks/Database/DevBuild.php: `doBuild($output, false, false)` args unverified; disabled by default (minor).
- src/Control/HealthCheckController.php: unauthenticated requests create HealthCheckProviderSecurity rows; table can be filled (minor).
