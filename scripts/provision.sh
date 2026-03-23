#!/usr/bin/env bash
set -euo pipefail

echo "==> Updating package metadata"
sudo dnf makecache -y

echo "==> Installing Apache and PHP"
sudo dnf install -y httpd php php-mysqlnd php-cli

echo "==> Enabling and starting Apache"
sudo systemctl enable httpd
sudo systemctl restart httpd

echo "==> Enabling and starting mariadb if installed"
if rpm -q mariadb-server >/dev/null 2>&1; then
  sudo systemctl enable mariadb || true
  sudo systemctl restart mariadb || true
fi

echo "==> Opening firewall ports"
if systemctl is-active firewalld >/dev/null 2>&1; then
  sudo firewall-cmd --permanent --add-service=http
  sudo firewall-cmd --permanent --add-port=3306/tcp
  sudo firewall-cmd --reload
fi

echo "==> Setting SELinux HTTPD network DB access if needed"
if command -v setsebool >/dev/null 2>&1; then
  sudo setsebool -P httpd_can_network_connect_db 1 || true
fi

echo "==> Creating app config directory"
sudo mkdir -p /etc/myapp
sudo chmod 755 /etc/myapp

echo "==> Writing app env file"
sudo tee /etc/myapp/app.env >/dev/null <<'EOF'
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=training_db
DB_USER=appuser
DB_PASS=ChangeMe123!
EOF

echo "==> Making app.env readable by Apache"
sudo chmod 644 /etc/myapp/app.env

echo "==> Importing schema if mysql client exists"
if command -v mysql >/dev/null 2>&1; then
  if mysql -u root -e "SELECT 1" >/dev/null 2>&1; then
    echo "MySQL root login without password succeeded."
    mysql -u root < /vagrant/sql/schema.sql || true
    mysql -u root < /vagrant/sql/seed.sql || true
  else
    echo "Skipping schema import: root auth requires a password or socket auth."
  fi
fi

echo "==> Provisioning complete"