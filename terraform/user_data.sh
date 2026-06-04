#!/bin/bash
set -e

# Log output
exec > >(tee /var/log/user-data.log)
exec 2>&1

echo "Starting user data script..."

# Update system
yum update -y
yum install -y amazon-cloudwatch-agent

# Install PHP and dependencies
amazon-linux-extras install php7.4 -y
yum install -y php-pdo php-mysql php-xml php-curl php-json

# Install Apache
yum install -y httpd mod_ssl

# Install git
yum install -y git

# Create application directory
mkdir -p /var/www/html/study-planner
cd /var/www/html/study-planner

# Clone the application from your repository
# You'll need to set up a GitHub/CodeCommit repository
# git clone https://your-repo-url.git .

# Set permissions
chown -R apache:apache /var/www/html
chmod -R 755 /var/www/html

# Configure Apache
cat > /etc/httpd/conf.d/study-planner.conf <<EOF
<VirtualHost *:80>
    ServerName _default_
    DocumentRoot /var/www/html/study-planner
    
    <Directory /var/www/html/study-planner>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog /var/log/httpd/study-planner-error.log
    CustomLog /var/log/httpd/study-planner-access.log combined
</VirtualHost>
EOF

# Enable .htaccess
sed -i 's/AllowOverride None/AllowOverride All/g' /etc/httpd/conf/httpd.conf

# Create .htaccess for URL rewriting
cat > /var/www/html/study-planner/.htaccess <<EOF
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?path=$1 [QSA,L]
</IfModule>
EOF

# Create environment configuration file
cat > /var/www/html/study-planner/.env <<EOF
DB_HOST=${db_host}
DB_USER=${db_user}
DB_PASS=${db_password}
DB_NAME=${db_name}
AWS_REGION=${region}
APP_ENV=production
EOF

chmod 600 /var/www/html/study-planner/.env
chown apache:apache /var/www/html/study-planner/.env

# Start Apache
systemctl enable httpd
systemctl start httpd

# Configure CloudWatch Logs
cat > /opt/aws/amazon-cloudwatch-agent/etc/amazon-cloudwatch-agent.json <<EOF
{
  "logs": {
    "logs_collected": {
      "files": {
        "collect_list": [
          {
            "file_path": "/var/log/httpd/study-planner-access.log",
            "log_group_name": "/aws/ec2/study-planner/apache-access",
            "log_stream_name": "{instance_id}"
          },
          {
            "file_path": "/var/log/httpd/study-planner-error.log",
            "log_group_name": "/aws/ec2/study-planner/apache-error",
            "log_stream_name": "{instance_id}"
          }
        ]
      }
    }
  }
}
EOF

# Start CloudWatch agent
/opt/aws/amazon-cloudwatch-agent/bin/amazon-cloudwatch-agent-ctl \
  -a fetch-config \
  -m ec2 \
  -s \
  -c file:/opt/aws/amazon-cloudwatch-agent/etc/amazon-cloudwatch-agent.json

echo "User data script completed"
