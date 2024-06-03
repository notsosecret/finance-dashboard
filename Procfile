release: php bin/console d:m:m && php bin/console tailwind:build && php bin/console asset-map:compile && php bin/console assets:install --symlink && php bin/console cache:clear
web: heroku-php-apache2 public/
