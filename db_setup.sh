#!/bin/bash

set -o pipefail

echo "Logging in as root to MariaDB"

read -s -p "Enter MariaDB root password: " db_pass
echo

echo "Setting up project DB..."

ERROR_OUTPUT=$(
    mariadb -u root -p"$db_pass" 2>&1 <<EOF
CREATE DATABASE pension_booking_system;
CREATE USER 'pension'@'localhost' IDENTIFIED BY '7529';
GRANT ALL PRIVILEGES ON pension_booking_system.* TO 'pension'@'localhost';
FLUSH PRIVILEGES;
EOF
)

STATUS=$?

if [ $STATUS -ne 0 ]; then
    echo "❌ Database setup failed"
    echo "Reason:"
    echo "$ERROR_OUTPUT"
    exit 1
fi
