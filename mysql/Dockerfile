FROM mysql:8.4

ENV MYSQL_DATABASE=appdb \
    MYSQL_USER=appuser

COPY mysql/init.sql /docker-entrypoint-initdb.d/init.sql

EXPOSE 3306