#!/bin/bash
# Quick AWS deployment status check

set -e

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_status() {
    if [ "$2" = "ok" ]; then
        echo -e "${GREEN}✓${NC} $1"
    else
        echo -e "${RED}✗${NC} $1"
    fi
}

log_info "Checking Study Planner deployment status..."
echo ""

# Check Terraform state
log_info "Terraform Resources:"
cd terraform

if [ -f terraform.tfstate ]; then
    EC2_ID=$(terraform output -raw web_server_instance_id 2>/dev/null || echo "N/A")
    WEB_IP=$(terraform output -raw web_server_public_ip 2>/dev/null || echo "N/A")
    DB_ENDPOINT=$(terraform output -raw db_address 2>/dev/null || echo "N/A")
    
    log_status "EC2 Instance: $EC2_ID" "ok"
    log_status "Web Server IP: $WEB_IP" "ok"
    log_status "Database Endpoint: $DB_ENDPOINT" "ok"
else
    log_status "No Terraform state found (infrastructure not deployed)" "error"
fi

cd ..

echo ""
log_info "AWS Resources Status:"

if command -v aws &> /dev/null; then
    # Check EC2 instances
    RUNNING_INSTANCES=$(aws ec2 describe-instances \
        --filters "Name=tag:Project,Values=StudyPlanner" \
                  "Name=instance-state-name,Values=running" \
        --query 'length(Reservations[].Instances[])' 2>/dev/null || echo "0")
    
    log_status "Running EC2 Instances: $RUNNING_INSTANCES" "ok"
    
    # Check RDS
    RDS_STATUS=$(aws rds describe-db-instances \
        --db-instance-identifier "study-planner-db" \
        --query 'DBInstances[0].DBInstanceStatus' 2>/dev/null || echo "Not found")
    
    log_status "RDS Status: $RDS_STATUS" "ok"
else
    echo "AWS CLI not available"
fi

echo ""
log_info "Application Access:"
if [ "$WEB_IP" != "N/A" ] && [ ! -z "$WEB_IP" ]; then
    echo "  URL: http://$WEB_IP"
else
    echo "  IP not available - infrastructure may not be deployed"
fi

echo ""
log_info "Status check complete"
