#!/bin/bash
sudo php bin/console doc:gen:entities --no-backup AppBundle;
sudo chown -R www-data:www-data var;
