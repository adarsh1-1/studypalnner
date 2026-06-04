FROM amazonlinux:2

# Install system dependencies
RUN yum update -y && \
    amazon-linux-extras install php7.4 -y && \
    yum install -y \
    httpd \
    php-pdo \
    php-mysql \
    php-xml \
    php-curl \
    php-json \
    php-mbstring \
    curl \
    git \
    && yum clean all

# Create application directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/study-planner/

# Set permissions
RUN chown -R apache:apache /var/www/html && \
    chmod -R 755 /var/www/html

# Configure Apache
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/httpd/conf/httpd.conf

# Create logs directory
RUN mkdir -p /var/www/html/study-planner/logs && \
    chown -R apache:apache /var/www/html/study-planner/logs && \
    chmod 755 /var/www/html/study-planner/logs

# Configure PHP
COPY docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Configure Apache VirtualHost
COPY docker/apache-vhost.conf /etc/httpd/conf.d/study-planner.conf

# Create .htaccess if it doesn't exist
RUN if [ ! -f /var/www/html/study-planner/.htaccess ]; then \
    cat > /var/www/html/study-planner/.htaccess << 'EOF' \
<IfModule mod_rewrite.c> \
    RewriteEngine On \
    RewriteCond %{REQUEST_FILENAME} !-f \
    RewriteCond %{REQUEST_FILENAME} !-d \
    RewriteRule ^(.*)$ index.php?path=$1 [QSA,L] \
</IfModule> \
EOF\
; fi

# Add health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

# Expose port
EXPOSE 80

# Start Apache
CMD ["/usr/sbin/httpd", "-D", "FOREGROUND"]
