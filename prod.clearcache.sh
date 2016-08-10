#!/bin/bash
sudo php bin/console cache:clear --env=prod --verbose;
sudo chown -R www-data:www-data var web/wsdls;
