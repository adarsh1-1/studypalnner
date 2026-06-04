# AWS Deployment Guide - Structured Study Planner

This guide provides comprehensive instructions for deploying the Structured Study Planner on AWS using Terraform, Ansible, and Git CI/CD.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Architecture Overview](#architecture-overview)
3. [Local Development Setup](#local-development-setup)
4. [AWS Deployment](#aws-deployment)
5. [Configuration](#configuration)
6. [Monitoring and Logs](#monitoring-and-logs)
7. [Troubleshooting](#troubleshooting)

## Prerequisites

### Required Tools

- **Terraform** >= 1.0 - Infrastructure as Code tool
- **Ansible** >= 2.10 - Configuration management
- **Git** - Version control
- **AWS CLI** >= 2.0 - AWS command-line interface
- **Docker** - For local development and testing
- **Docker Compose** - For local multi-container setup

### AWS Requirements

- AWS Account with appropriate permissions
- AWS Access Keys configured locally
- VPC and security group setup knowledge
- RDS MySQL familiarity

### Installation

#### macOS
```bash
brew install terraform ansible awscli git docker docker-compose
```

#### Ubuntu/Debian
```bash
sudo apt-get update
sudo apt-get install -y terraform ansible awscli git docker.io docker-compose
sudo usermod -aG docker $USER
```

#### Windows (Using WSL2)
```bash
# Inside WSL2
sudo apt-get update
sudo apt-get install -y terraform ansible awscli git
```

## Architecture Overview

```
┌─────────────────────────────────────┐
│         Internet Users              │
└───────────┬─────────────────────────┘
            │
            ▼
┌─────────────────────────────────────┐
│      AWS VPC (10.0.0.0/16)          │
│                                     │
│  ┌──────────────────────────────┐   │
│  │  Public Subnets (Web Tier)   │   │
│  │  ┌────────────────────────┐  │   │
│  │  │   EC2 Instance         │  │   │
│  │  │ (Apache + PHP)         │  │   │
│  │  │ Port 80/443            │  │   │
│  │  └────────────────────────┘  │   │
│  └──────────────────────────────┘   │
│           │                         │
│           ▼                         │
│  ┌──────────────────────────────┐   │
│  │  Private Subnets (DB Tier)   │   │
│  │  ┌────────────────────────┐  │   │
│  │  │   RDS MySQL Instance   │  │   │
│  │  │   (study_planner DB)   │  │   │
│  │  │   Port 3306            │  │   │
│  │  └────────────────────────┘  │   │
│  └──────────────────────────────┘   │
│                                     │
└─────────────────────────────────────┘
```

### Key Components

- **VPC**: Virtual Private Cloud for network isolation
- **EC2**: Application server with Apache and PHP
- **RDS MySQL**: Managed database service
- **Security Groups**: Firewall rules for network access
- **Internet Gateway**: Entry point for public traffic
- **NAT Gateway** (Optional): For outbound traffic from private subnets

## Local Development Setup

### Using Docker Compose

Start the application locally with all services:

```bash
docker-compose up -d
```

Services running:
- **PHP Application**: http://localhost
- **MySQL Database**: localhost:3306

### Access the Application

- URL: http://localhost
- Database: study_planner
- Database User: appuser
- Database Password: apppassword

### Stopping Services

```bash
docker-compose down
```

To remove volumes as well:
```bash
docker-compose down -v
```

## AWS Deployment

### Step 1: Configure AWS Credentials

```bash
aws configure
```

Enter your AWS Access Key, Secret Key, region, and output format.

Verify configuration:
```bash
aws sts get-caller-identity
```

### Step 2: Prepare Terraform

```bash
cd terraform
cp terraform.tfvars.example terraform.tfvars
```

Edit `terraform.tfvars` with your settings:
```hcl
aws_region           = "us-east-1"
environment          = "dev"
db_password          = "YourSecurePassword123!"
enable_multi_az      = false  # Set to true for production
```

### Step 3: Initialize Terraform

```bash
cd terraform
terraform init
```

This downloads required providers and prepares the working directory.

### Step 4: Plan Infrastructure

```bash
terraform plan -out=tfplan
```

Review the planned changes to ensure they're correct.

### Step 5: Apply Infrastructure

```bash
terraform apply tfplan
```

Terraform will create:
- VPC with public and private subnets
- EC2 instance for the web application
- RDS MySQL database instance
- Security groups and network configuration
- IAM roles and policies

**Note**: This may take 5-10 minutes.

### Step 6: Retrieve Outputs

After successful apply, get the infrastructure details:

```bash
terraform output
```

Important outputs:
- `web_server_public_ip`: Public IP of your application
- `db_address`: RDS endpoint for database connection
- `application_url`: URL to access your application

### Step 7: Configure Ansible

Create dynamic inventory from Terraform outputs:

```bash
cd ../ansible

# Update inventory.yml with your DNS/IP details from terraform output
edit inventory.yml
```

### Step 8: Deploy Application with Ansible

```bash
cd ansible

# Set required variables
export DB_HOST="<your-rds-endpoint>"
export DB_USER="admin"
export DB_PASS="<your-password>"
export AWS_REGION="us-east-1"

# Run playbook
ansible-playbook -i inventory.yml playbook.yml
```

The playbook will:
- Install PHP, Apache, and required extensions
- Configure web server
- Set proper permissions
- Configure CloudWatch monitoring

### Step 9: Initialize Database

```bash
ansible-playbook -i inventory.yml database.yml
```

This imports the database schema and creates necessary tables.

## Configuration

### Environment Variables

Create a `.env` file in the application root:

```bash
DB_HOST=<rds-endpoint>
DB_USER=admin
DB_PASS=<secure-password>
DB_NAME=study_planner
AWS_REGION=us-east-1
APP_ENV=production
APP_DEBUG=false
```

### Terraform Variables

Key variables in `terraform/variables.tf`:

| Variable | Default | Purpose |
|----------|---------|---------|
| `aws_region` | us-east-1 | AWS region for deployment |
| `environment` | dev | Environment name (dev/staging/prod) |
| `ec2_instance_type` | t3.micro | EC2 instance size |
| `db_instance_class` | db.t3.micro | RDS instance size |
| `enable_multi_az` | false | High availability setup |

### Scaling

For production, adjust in `terraform.tfvars`:

```hcl
# Production settings
environment          = "prod"
ec2_instance_type    = "t3.small"
db_instance_class    = "db.t3.small"
db_allocated_storage = 100
enable_multi_az      = true
```

## Monitoring and Logs

### CloudWatch Integration

Logs are automatically sent to CloudWatch:

- **Apache Access**: `/aws/ec2/study-planner/apache-access`
- **Apache Error**: `/aws/ec2/study-planner/apache-error`
- **Application**: `/aws/ec2/study-planner/application`

### View Logs in AWS Console

1. Open AWS CloudWatch console
2. Navigate to Log Groups
3. Select log group to view logs

### SSH Access to EC2

```bash
ssh -i ~/.ssh/aws-key.pem ec2-user@<public-ip>
```

### Tail Live Logs

```bash
aws logs tail /aws/ec2/study-planner/application --follow
```

### View Application Logs Locally

```bash
# Get recent logs
tail -f /var/www/html/study-planner/logs/app.log

# On EC2 instance
ssh -i ~/.ssh/aws-key.pem ec2-user@<public-ip> 'tail -f /var/www/html/study-planner/logs/app.log'
```

## Git Workflow

### Initialize Git Repository

```bash
git init
git add .
git commit -m "Initial commit: Structured Study Planner with AWS infrastructure"
```

### Push to Remote Repository

```bash
git remote add origin https://github.com/your-username/study-planner.git
git branch -M main
git push -u origin main
```

### CI/CD Pipeline

The `.github/workflows/deploy.yml` workflow automatically:

1. **Tests** the code on every push
2. **Builds** a Docker image
3. **Validates** Terraform configuration
4. **Deploys** infrastructure changes (on main branch)
5. **Runs** Ansible playbooks for configuration
6. **Notifies** deployment status

### GitHub Secrets Required

1. Go to Repository Settings → Secrets
2. Add the following secrets:
   - `AWS_ACCESS_KEY_ID`: Your AWS access key
   - `AWS_SECRET_ACCESS_KEY`: Your AWS secret key
   - `SLACK_WEBHOOK`: (Optional) Slack notification webhook

## Troubleshooting

### Terraform Issues

#### "Access Denied" Error
```bash
# Verify AWS credentials
aws sts get-caller-identity

# Reconfigure credentials
aws configure
```

#### "Resource already exists"
```bash
# Terraform state corruption - refresh
terraform refresh

# Or manually import existing resource
terraform import aws_instance.web i-xxxxx
```

### Ansible Issues

#### SSH Connection Failed
```bash
# Verify key permissions
chmod 600 ~/.ssh/aws-key.pem

# Test SSH connection manually
ssh -i ~/.ssh/aws-key.pem ec2-user@<public-ip>
```

#### Python Not Found
```bash
# Install Python on EC2
ssh -i ~/.ssh/aws-key.pem ec2-user@<public-ip> 'sudo yum install -y python3'
```

### Application Issues

#### Database Connection Failed
```bash
# Check RDS endpoint is correct
echo $DB_HOST

# Verify security groups allow traffic
aws ec2 describe-security-groups --group-ids sg-xxxxx

# Test connection from EC2
mysql -h <rds-endpoint> -u admin -p -e "SELECT 1;"
```

#### PHP Errors
```bash
# Check PHP error log
tail -f /var/log/httpd/study-planner-error.log

# Test PHP syntax
php -l index.php
```

#### Permissions Issues
```bash
# Fix file permissions on EC2
sudo chown -R apache:apache /var/www/html/study-planner
sudo chmod -R 755 /var/www/html/study-planner
sudo systemctl restart httpd
```

## Cleanup and Destruction

### Remove All AWS Resources

```bash
cd terraform
terraform destroy
```

**Warning**: This will delete all infrastructure including the database. Ensure you have backups.

### Remove RDS Snapshot

```bash
aws rds delete-db-snapshot --db-snapshot-identifier <snapshot-id> --region us-east-1
```

## Security Best Practices

1. **Secrets Management**
   - Never commit `.env` or `terraform.tfvars` with real credentials
   - Use AWS Secrets Manager for production

2. **Database**
   - Use strong passwords (min 12 characters)
   - Enable encryption for RDS
   - Enable automated backups

3. **Network**
   - Restrict SSH access to known IPs
   - Use VPN for administrative access
   - Enable WAF for production

4. **Application**
   - Keep APP_DEBUG=false in production
   - Regularly update PHP and dependencies
   - Use HTTPS only (configure SSL certificate)

## Support and Documentation

- [Terraform AWS Provider Docs](https://registry.terraform.io/providers/hashicorp/aws/latest/docs)
- [Ansible Documentation](https://docs.ansible.com/)
- [AWS RDS Documentation](https://docs.aws.amazon.com/rds/)
- [PHP PDO Documentation](https://www.php.net/manual/en/book.pdo.php)

## Contributing

1. Create a feature branch: `git checkout -b feature/your-feature`
2. Commit changes: `git commit -am 'Add new feature'`
3. Push to branch: `git push origin feature/your-feature`
4. Submit a Pull Request

## License

[Add your license information]
