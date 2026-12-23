# Releases

## Unreleased
- Production image and GitHub Actions workflow for the Kubernetes infrastructure (`.docker/prod`)
- Production logs go to stderr
- Generated packages get `wsdltophp/packagebase` from the image, as Packagist does not support Composer 1 anymore

## 3.1.9 - 2020-12-20
- Fix PayPal recurring profile creation

## 3.1.8 - 2020-09-30
- Avoid Sami doc generation to be limited by memory

## 3.1.7 - 2020-09-20
- Fix Sami doc generation command line (Process usage had changed)

## 3.1.6 - 2020-09-17
- Add missing Sonata bundles

## 3.1.5 - 2020-09-17
- Upgrade dependencies
- Fix double PayPal payment on recurring profile creation
- Replace warn to warning call on logger

## 3.1.4 - 2019-11-22
- Update phoneNumberIQY446 default value, lint source code

## 3.1.3 - 2019-09-06
- Add token as invoice identification field for PayPal event

## 3.1.2 - 2019-08-22
- Block false use registrations,
- Remove duplicated message for unique email entity,
- Review registration template error display

## 3.1.1 - 2019-08-20
- Ensure starting/ending space are not taken into account for WSDL update

## 3.1.0 - 2019-08-19
- Use latest wsdltophp dependencies releases:
    - packagebase: ~2
    - packagegenerator: 3.2.3
    - package-paypal: 204.3.0

## 3.0.3 - 2019-05-27
- Finalize/Validate decoration of form.resolved_type_factory service

## 3.0.2 - 2019-05-27
- Disable form.resolved_type_factory argument replacement for now

## 3.0.1 - 2019-05-27
- Fix AppCompilerpass

## 3.0.0 - 2019-05-27
- Migration to SF 4
- Minor improvements in JS

## 2.0.3 - 2018-10-09
- Handle PayPal recurring payment event
- Improve IOException message
- Add docker settings
- Use parameter for ES host
- Define MySQL server version to avoid useless Doctrine query

## 2.0.2 - 2017-09-17
- Update dependencies versions such as wsdltophp/packagegenerator to 2.8.5

## 2.0.1 - 2017-08-14
- On recurring payment validation, billingPlanEndAt date must be updated, add renewPlanEndAt method in User class

## 2.0.0 - 2017-08-12
- Publish first "send requests" feature version
- Add Hubspot tag
- Review package options display (table)
- Add ElasticSearch Service
- Add Sentry
- Add Support online and Feedback from Send request feature

## 1.3.1 - 2017-08-02
- Update vendor dependencies

## 1.3.0 - 2017-05-04
- Improve admin panel
- WIP on Execution tab

## 1.2.1 - 2017-03-10
- Implement Vote admin interface

## 1.2.0 - 2017-03-08
- Implement new Provider admin interfaces, update some package dependencies

## 1.1.1 - 2017-02-03
- Minor User::privatePlanIsWaitingPaymentConfirmation fix

## 1.1.0 - 2017-02-03
- Implement private plan paid with Stripe and PayPal

## 1.0.15 - 2017-02-25
- Update wsdltophp/packagegenerator release to 2.5.1

## 1.0.14 - 2017-02-03
- On new wsdl version, associate this version to the new version, otherwise the new package still uses the previous version

## 1.0.13 - 2017-01-28
- Fix wsdl content update detection when new content is empty

## 1.0.12 - 2017-01-27
- Fix variable usage when detecting a wsdl update

## 1.0.11 - 2017-01-17
- Add sitemap.xml generation

## 1.0.10 - 2017-01-17
- Add task to detect wsdl updates
- Improve package generation in order to avoid using WSDL uri
- Auto complete fields for package/version creation
- Avoid deletion of a WSDL/version when a package is being generated
- Add product version in assets url

## 1.0.9 - 2017-01-13
- Replace call to getPublic by isPublic on wsdl entity when testing if package has to be pinged

## 1.0.8 - 2017-01-12
- Fix Wsdl path replacement in composer.json and tutorial.php files

## 1.0.7 - 2017-01-12
- Minor update on features display on homepage

## 1.0.6 - 2017-01-11
- Several text updates
- Placeholder for WSDL content textarea

## 1.0.5 - 2017-01-09
- Fix basic authentication handling

## 1.0.4 - 2017-01-07
- Implement GA tracking id based on parameters.yml, track features voting events using GA

## 1.0.2, 1.0.3 - 2017-01-06
- Hotfixes in order to:
    - differentiate logged in user and user object passed to templates
    - fix voting for feature behaviour

## 1.0.1 - 2017-01-06
- Add vote for feature on homepage, review routes definition

## 1.0.0 - 2017-01-05
- Initial release including:
    - basic features wuch as emails,
    - package generation,
    - profile page,
    - packages exploration,
    - package downloads,
    - profile basic edition/deletion,
    - package/version/project deletion
