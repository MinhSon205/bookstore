FROM mysql:8.0
COPY docker/mysql/my.cnf /etc/mysql/conf.d/php56.cnf
COPY docker/init.sql /docker-entrypoint-initdb.d/init.sql
