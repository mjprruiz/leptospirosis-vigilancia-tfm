ARG MARIADB_IMAGE=mariadb:10.6
FROM ${MARIADB_IMAGE}

COPY *.sql /docker-entrypoint-initdb.d/
