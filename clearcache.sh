#!/bin/bash
sudo php bin/console cache:clear;
sudo chown -R www-data:www-data var web/wsdls;
