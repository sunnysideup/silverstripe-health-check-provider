# Silverstripe health check provider module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-health-check-provider.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-health-check-provider)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-health-check-provider/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-health-check-provider/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-health-check-provider/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-health-check-provider?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/health-check-provider/version)](https://packagist.org/packages/sunnysideup/health-check-provider)
[![License](https://poser.pugx.org/sunnysideup/health-check-provider/license)](https://packagist.org/packages/sunnysideup/health-check-provider)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/health-check-provider/d/monthly)](https://packagist.org/packages/sunnysideup/health-check-provider)


## TL;DR

### Outstanding issues (Silverstripe 6 review)
- composer.json: only `silverstripe/framework` is required, but code also uses admin, cms, versioned, errorpage, asset-admin (minor).
- composer.json `suggest`: sunnysideup/test-email, silverstripe/externallinks, bringyourownideas/* (maintenance, composer-update-checker, composer-security-checker) left in suggest; SS6 compatibility not confirmed. Optional features (minor).
- src/Checks/Content/PageEditsInLastYear.php: raw `SiteTree_Versions` SQL, verify on SS6 (minor).
- src/Checks/Database/DevBuild.php: `doBuild($output, false, false)` args unverified; disabled by default (minor).
- src/Control/HealthCheckController.php: unauthenticated requests create HealthCheckProviderSecurity rows; table can be filled (minor).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/health-check-provider
```

### Configuration



In the `_config` folder you will find the `health-check-provider.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `health-check-provider.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
