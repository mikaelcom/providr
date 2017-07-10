#!/bin/bash
sudo php bin/console cache:clear --no-warmup;
sudo chown -R www-data:www-data var web/wsdls web/uploads;
sudo chmod -R 777 var web/wsdls web/uploads;
