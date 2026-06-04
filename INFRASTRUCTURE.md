# Infrastructure Setup Reference

This document provides quick reference for the infrastructure components.

## File Structure

```
project-root/
├── terraform/                    # Infrastructure as Code
│   ├── provider.tf              # AWS provider configuration
│   ├── variables.tf             # Input variables
│   ├── main.tf                  # Core infrastructure
│   ├── outputs.tf               # Output values
│   ├── user_data.sh             # EC2 initialization script
│   ├── terraform.tfvars.example # Variables template
│   └── .terraform/              # (Auto-generated)
├── ansible/                      # Configuration Management
│   ├── playbook.yml             # Main playbook
│   ├── database.yml             # Database initialization
│   ├── inventory.yml            # Inventory file
│   ├── templates/               # Configuration templates
│   │   ├── apache-vhost.conf.j2
│   │   ├── env.j2
│   │   ├── config-aws.php.j2
│   │   └── cloudwatch-config.json.j2
│   └── roles/                   # (Optional) Ansible roles
├── docker/                       # Docker configuration
│   ├── php.ini                  # PHP configuration
│   └── apache-vhost.conf        # Apache configuration
├── .github/                      # GitHub configuration
│   └── workflows/
│       └── deploy.yml            # CI/CD pipeline
├── Dockerfile                    # Docker image definition
├── docker-compose.yml            # Local development setup
├── .gitignore                    # Git ignore patterns
├── config.php                    # Application configuration (AWS-ready)
└── [other PHP files]
```

## AWS Resources Created

### Network
- **VPC**: 10.0.0.0/16
- **Public Subnets**: 10.0.1.0/24, 10.0.2.0/24
- **Private Subnets**: 10.0.10.0/24, 10.0.11.0/24
- **Internet Gateway**: For public internet access
- **Route Tables**: For subnet routing

### Compute
- **EC2 Instance**: t3.micro (configurable)
  - Amazon Linux 2 AMI
  - Apache + PHP 7.4
  - Security Group: Ports 22, 80, 443

### Database
- **RDS MySQL**: 8.0.35
  - Instance: db.t3.micro (configurable)
  - Storage: 20GB gp3 (configurable)
  - Multi-AZ: Optional
  - Backups: 7-day retention

### Security
- **IAM Role**: EC2 instance profile for AWS service access
- **Security Groups**: 
  - Web tier: Allows ports 22, 80, 443
  - Database tier: Allows MySQL port 3306 from web tier

### Monitoring
- **CloudWatch Agent**: Collects logs and metrics
- **CloudWatch Log Groups**: For application logs

## Deployment Workflow

```
┌──────────────────┐
│  Git Push to     │
│  Main Branch     │
└────────┬─────────┘
         │
         ▼
┌──────────────────────┐
│  1. Run Tests        │
│     (PHP syntax)     │
└────────┬─────────────┘
         │
         ▼
┌──────────────────────┐
│  2. Build Docker     │
│     Image & Push     │
│     to ECR           │
└────────┬─────────────┘
         │
         ▼
┌──────────────────────┐
│  3. Validate &       │
│     Plan Terraform   │
└────────┬─────────────┘
         │
         ▼
┌──────────────────────┐
│  4. Apply Terraform  │
│     (Infrastructure) │
└────────┬─────────────┘
         │
         ▼
┌──────────────────────┐
│  5. Run Ansible      │
│     Playbooks        │
│     (Config Mgmt)    │
└────────┬─────────────┘
         │
         ▼
┌──────────────────────┐
│  6. Deployment       │
│     Complete         │
└──────────────────────┘
```

## Key Commands

### Terraform

```bash
# Initialize Terraform working directory
terraform init

# Validate configuration syntax
terraform validate

# Format Terraform files
terraform fmt -recursive

# Plan infrastructure changes
terraform plan -out=tfplan

# Apply infrastructure changes
terraform apply tfplan

# Destroy infrastructure
terraform destroy

# View outputs
terraform output

# View state
terraform show

# Refresh state
terraform refresh
```

### Ansible

```bash
# Validate playbook syntax
ansible-playbook -i inventory.yml --syntax-check playbook.yml

# Run playbook in check mode (dry-run)
ansible-playbook -i inventory.yml playbook.yml --check

# Run playbook with verbose output
ansible-playbook -i inventory.yml playbook.yml -v

# Run specific tags
ansible-playbook -i inventory.yml playbook.yml --tags "apache"

# Run on specific hosts
ansible-playbook -i inventory.yml playbook.yml --limit webservers
```

### Docker

```bash
# Build image
docker build -t study-planner:latest .

# Run container
docker run -p 80:80 study-planner:latest

# Docker Compose
docker-compose up -d           # Start services
docker-compose logs -f         # View logs
docker-compose exec php-app bash # Access container
docker-compose down            # Stop services
```

### AWS CLI

```bash
# List EC2 instances
aws ec2 describe-instances --region us-east-1

# Get RDS endpoint
aws rds describe-db-instances --db-instance-identifier study-planner-db

# View CloudWatch logs
aws logs describe-log-groups
aws logs tail /aws/ec2/study-planner/application --follow

# Scale EC2 (change instance type)
aws ec2 modify-instance-attribute
```

## Environment Variables

Common environment variables used:

| Variable | Example | Purpose |
|----------|---------|---------|
| AWS_REGION | us-east-1 | AWS region for resources |
| DB_HOST | db.xxxxx.rds.amazonaws.com | RDS endpoint |
| DB_USER | admin | Database username |
| DB_PASS | SecurePass123 | Database password |
| DB_NAME | study_planner | Database name |
| APP_ENV | production | Application environment |
| APP_DEBUG | false | Debug mode toggle |

## Security Considerations

1. **Secrets**: Store in AWS Secrets Manager or GitHub Secrets
2. **SSH Keys**: Use AWS Key Pairs, never commit to Git
3. **IAM**: Create specific roles with minimal permissions
4. **Network**: Use security groups to restrict traffic
5. **TLS/SSL**: Use ACM certificates for HTTPS
6. **Backups**: Enable automated RDS backups
7. **Logging**: Enable CloudTrail for audit logs

## Cost Optimization

### Current Configuration (Minimal Cost)
- EC2 t3.micro: ~$5-10/month (eligible for free tier)
- RDS db.t3.micro: ~$10-15/month (eligible for free tier)
- Data transfer: ~$1-5/month
- **Total**: ~$20-30/month (within AWS Free Tier limits)

### Production Configuration (Higher Cost)
- EC2 t3.small with ALB: ~$50-100/month
- RDS db.t3.small with Multi-AZ: ~$100-150/month
- NAT Gateway: ~$30-45/month
- Data transfer: ~$10-20/month
- **Total**: ~$200-300/month

## High Availability Setup (Optional)

For production deployments:

1. **Horizontally Scale EC2**: Use Auto Scaling Groups with multiple instances
2. **Load Balancer**: Add Application Load Balancer (ALB)
3. **RDS Multi-AZ**: Enable for database redundancy
4. **CloudFront**: Add CDN for static assets
5. **NAT Gateway**: For outbound traffic from private subnets

Update `terraform/main.tf` to include these components.

## Disaster Recovery

### Backup Strategy
- RDS automated backups: 7-day retention
- Manual snapshots: Monthly
- Application code: GitHub repository

### Recovery Process
1. Restore RDS from snapshot
2. Update database endpoint in config
3. Re-deploy application using Terraform and Ansible

## Monitoring Stack

- **CloudWatch**: Logs and metrics
- **Application Logs**: `/var/www/html/study-planner/logs/app.log`
- **Apache Logs**: `/var/log/httpd/study-planner-*.log`
- **System Metrics**: CPU, Memory, Disk usage

## Useful Resources

- [AWS EC2 Documentation](https://docs.aws.amazon.com/ec2/)
- [AWS RDS Documentation](https://docs.aws.amazon.com/rds/)
- [Terraform AWS Provider](https://registry.terraform.io/providers/hashicorp/aws/latest)
- [Ansible Best Practices](https://docs.ansible.com/ansible/latest/user_guide/playbooks_best_practices.html)
- [Docker Documentation](https://docs.docker.com/)
