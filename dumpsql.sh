#!/bin/bash
sudo php bin/console doc:sch:up --dump-sql;
sudo chown -R www-data:www-data var;
