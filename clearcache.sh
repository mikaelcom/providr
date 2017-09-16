#!/bin/bash
sudo chmod -R a+w var;
bin/console cache:clear --no-warmup;
