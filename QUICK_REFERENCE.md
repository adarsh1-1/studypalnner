#!/bin/bash
# Quick reference guide

cat << 'EOF'
╔════════════════════════════════════════════════════════════════╗
║  Structured Study Planner - AWS Deployment Quick Reference     ║
╚════════════════════════════════════════════════════════════════╝

📋 PROJECT STRUCTURE
├── terraform/          Infrastructure as Code (Terraform)
├── ansible/            Configuration Management (Ansible)
├── docker/             Docker configuration files
├── .github/            GitHub Actions CI/CD pipelines
├── scripts/            Deployment helper scripts
└── config.php          AWS-ready application config

🚀 QUICK START - LOCAL DEVELOPMENT

  1. Start Docker services:
     docker-compose up -d

  2. Access application:
     http://localhost

  3. Stop services:
     docker-compose down

🚀 QUICK START - AWS DEPLOYMENT

  1. Configure AWS credentials:
     aws configure

  2. Prepare Terraform variables:
     cd terraform
     cp terraform.tfvars.example terraform.tfvars
     # Edit terraform.tfvars with your settings

  3. Run deployment script:
     bash scripts/deploy.sh

  4. Access deployed application:
     http://<public-ip-from-terraform-output>

📊 KEY COMMANDS

Terraform:
  terraform plan              Plan infrastructure changes
  terraform apply             Apply infrastructure changes
  terraform destroy           Destroy all infrastructure
  terraform output            Show output values

Ansible:
  ansible-playbook -i inventory.yml playbook.yml    Configure servers

Docker:
  docker-compose up -d        Start services
  docker-compose down         Stop services
  docker-compose logs -f      View logs

AWS CLI:
  aws ec2 describe-instances  List EC2 instances
  aws rds describe-db-instances  List RDS databases
  aws logs tail <log-group> --follow  View CloudWatch logs

🔒 SECURITY

  ⚠️  NEVER commit secrets:
      - terraform.tfvars (with real passwords)
      - .env files with real credentials
      - AWS access keys

  Use environment variables or AWS Secrets Manager instead

📂 FILE LOCATIONS

Config Files:
  terraform/terraform.tfvars         Terraform variables
  .env                               Environment variables
  ansible/inventory.yml              Ansible inventory

Logs (on EC2):
  /var/log/httpd/study-planner-*.log Apache logs
  /var/www/html/study-planner/logs/  Application logs

Database:
  RDS Endpoint: get from terraform output

🐛 TROUBLESHOOTING

SSH Access:
  ssh -i ~/.ssh/aws-key.pem ec2-user@<public-ip>

View Terraform State:
  terraform show
  terraform state list

Test Database Connection:
  mysql -h <rds-endpoint> -u admin -p

View Application Logs:
  tail -f /var/www/html/study-planner/logs/app.log

🧹 CLEANUP

Destroy all AWS resources:
  bash scripts/destroy.sh

Warning: This is irreversible!

📖 DOCUMENTATION

  AWS_DEPLOYMENT.md       Complete deployment guide
  INFRASTRUCTURE.md       Infrastructure reference
  README.md               Project overview

🌐 USEFUL LINKS

  Terraform Docs:     https://www.terraform.io/docs
  Ansible Docs:       https://docs.ansible.com/
  AWS Documentation:  https://docs.aws.amazon.com/
  Docker Docs:        https://docs.docker.com/

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

For detailed information, see AWS_DEPLOYMENT.md

EOF
