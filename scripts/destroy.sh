#!/bin/bash
# Destroy AWS infrastructure for Structured Study Planner
# WARNING: This will delete all resources including the database!

set -e

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

# Safety checks
log_warn "========== WARNING: INFRASTRUCTURE DESTRUCTION =========="
log_warn "This will DELETE all AWS resources:"
log_warn "  - EC2 instances"
log_warn "  - RDS database"
log_warn "  - VPC and subnets"
log_warn "  - Security groups"
log_warn "  - All other associated resources"
log_warn ""
log_warn "This action is IRREVERSIBLE!"
log_warn "========================================================"
log_warn ""

read -p "Type 'destroy' to confirm infrastructure destruction: " confirmation

if [ "$confirmation" != "destroy" ]; then
    log_info "Destruction cancelled"
    exit 0
fi

read -p "Are you absolutely sure? (yes/no): " final_confirmation

if [ "$final_confirmation" != "yes" ]; then
    log_info "Destruction cancelled"
    exit 0
fi

# Proceed with destruction
log_warn "Destroying infrastructure..."

cd terraform

if terraform plan -destroy -out=destroy.tfplan; then
    log_info "Destruction plan created"
    terraform apply destroy.tfplan
    log_info "Infrastructure destroyed successfully"
else
    log_error "Failed to create destruction plan"
    exit 1
fi

cd ..

log_info "Cleanup complete"
