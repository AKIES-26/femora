#!/usr/bin/env bash
set -e

# Start the MariaDB (MySQL) service whenever the Codespace starts
sudo service mariadb start

# Allow PHP and the terminal mysql client to connect as 'root' with no password in development
sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING PASSWORD(''); CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY ''; GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION; FLUSH PRIVILEGES;" || true
