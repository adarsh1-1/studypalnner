#!/bin/bash
# Deploy script for Structured Study Planner on AWS
# This script orchestrates Terraform and Ansible deployment

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
TERRAFORM_DIR="terraform"
ANSIBLE_DIR="ansible"
REGION="${AWS_REGION:-us-east-1}"
ENVIRONMENT="${ENVIRONMENT:-dev}"

# Functions
log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

check_prerequisites() {
    log_info "Checking prerequisites..."
    
    local missing_tools=()
    
    command -v terraform &> /dev/null || missing_tools+=("terraform")
    command -v ansible &> /dev/null || missing_tools+=("ansible")
    command -v aws &> /dev/null || missing_tools+=("aws-cli")
    
    if [ ${#missing_tools[@]} -gt 0 ]; then
        log_error "Missing required tools: ${missing_tools[*]}"
        exit 1
    fi
    
    log_info "All prerequisites satisfied"
}

validate_aws_credentials() {
    log_info "Validating AWS credentials..."
    
    if ! aws sts get-caller-identity &> /dev/null; then
        log_error "AWS credentials not configured or invalid"
        exit 1
    fi
    
    log_info "AWS credentials validated"
}

terraform_init() {
    log_info "Initializing Terraform..."
    cd "$TERRAFORM_DIR"
    terraform init
    cd ..
}

terraform_validate() {
    log_info "Validating Terraform configuration..."
    cd "$TERRAFORM_DIR"
    terraform validate
    cd ..
}

terraform_plan() {
    log_info "Planning Terraform changes..."
    cd "$TERRAFORM_DIR"
    terraform plan -out=tfplan
    cd ..
}

terraform_apply() {
    log_info "Applying Terraform configuration..."
    cd "$TERRAFORM_DIR"
    terraform apply tfplan
    
    # Export outputs
    log_info "Exporting Terraform outputs..."
    terraform output -json > ../terraform-outputs.json
    cd ..
}

get_terraform_outputs() {
    log_info "Retrieving Terraform outputs..."
    
    cd "$TERRAFORM_DIR"
    export WEB_SERVER_IP=$(terraform output -raw web_server_public_ip 2>/dev/null || echo "")
    export DB_ENDPOINT=$(terraform output -raw db_address 2>/dev/null || echo "")
    export DB_PORT=$(terraform output -raw db_port 2>/dev/null || echo "3306")
    cd ..
    
    if [ -z "$WEB_SERVER_IP" ]; then
        log_error "Failed to retrieve Terraform outputs"
        exit 1
    fi
    
    log_info "Web Server IP: $WEB_SERVER_IP"
    log_info "Database Endpoint: $DB_ENDPOINT"
}

wait_for_instance() {
    log_info "Waiting for EC2 instance to be ready..."
    
    local max_attempts=30
    local attempt=0
    
    while [ $attempt -lt $max_attempts ]; do
        if ssh -o StrictHostKeyChecking=no -o ConnectTimeout=5 \
            -i ~/.ssh/aws-key.pem ec2-user@"$WEB_SERVER_IP" 'echo "OK"' 2>/dev/null; then
            log_info "Instance is ready"
            return 0
        fi
        attempt=$((attempt + 1))
        log_warn "Instance not ready yet... (attempt $attempt/$max_attempts)"
        sleep 10
    done
    
    log_error "Instance failed to become ready"
    exit 1
}

run_ansible_playbooks() {
    log_info "Running Ansible playbooks..."
    
    cd "$ANSIBLE_DIR"
    
    # Update inventory
    log_info "Updating Ansible inventory..."
    sed -i.bak "s/<web_server_public_ip>/$WEB_SERVER_IP/g" inventory.yml
    sed -i.bak "s/<rds_endpoint>/$DB_ENDPOINT/g" inventory.yml
    
    # Run main playbook
    log_info "Running configuration playbook..."
    ansible-playbook -i inventory.yml \
        -e "rds_endpoint=$DB_ENDPOINT" \
        -e "web_server_public_ip=$WEB_SERVER_IP" \
        playbook.yml
    
    # Initialize database
    log_info "Initializing database..."
    ansible-playbook -i inventory.yml \
        -e "rds_endpoint=$DB_ENDPOINT" \
        database.yml
    
    cd ..
}

verify_deployment() {
    log_info "Verifying deployment..."
    
    log_info "Testing web server connectivity..."
    if curl -f "http://$WEB_SERVER_IP" > /dev/null 2>&1; then
        log_info "Web server is responding"
    else
        log_warn "Web server not responding yet, it may still be initializing"
    fi
    
    log_info "Testing database connectivity..."
    if mysql -h "$DB_ENDPOINT" -u admin -p"$DB_PASSWORD" -e "SELECT 1;" > /dev/null 2>&1; then
        log_info "Database is accessible"
    else
        log_warn "Could not verify database connection (this is normal if security groups restrict access)"
    fi
}

print_summary() {
    log_info "========== DEPLOYMENT SUMMARY =========="
    echo ""
    echo "Application URL: http://$WEB_SERVER_IP"
    echo "Database Endpoint: $DB_ENDPOINT"
    echo "Database Port: $DB_PORT"
    echo ""
    echo "Next steps:"
    echo "1. Access the application at http://$WEB_SERVER_IP"
    echo "2. Configure your domain DNS to point to: $WEB_SERVER_IP"
    echo "3. Set up SSL certificate using AWS Certificate Manager"
    echo "4. Configure Auto Scaling and Load Balancer for production"
    echo ""
    echo "To destroy infrastructure:"
    echo "cd terraform && terraform destroy"
    echo ""
    log_info "=========================================="
}

# Main execution
main() {
    log_info "Starting Structured Study Planner deployment to AWS"
    
    check_prerequisites
    validate_aws_credentials
    terraform_init
    terraform_validate
    
    read -p "Do you want to proceed with Terraform plan? (y/n) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        log_info "Deployment cancelled"
        exit 0
    fi
    
    terraform_plan
    
    read -p "Do you want to apply these changes? (y/n) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        log_info "Deployment cancelled"
        exit 0
    fi
    
    terraform_apply
    get_terraform_outputs
    wait_for_instance
    run_ansible_playbooks
    verify_deployment
    print_summary
    
    log_info "Deployment completed successfully!"
}

# Run main function
main "$@"
