# Git Configuration Guide

This guide covers Git workflow for the Structured Study Planner project.

## Initial Setup

### Initialize Git Repository

```bash
cd /path/to/project
git init
```

### Add Remote Repository

```bash
git remote add origin https://github.com/your-username/study-planner.git
```

### Verify Remote

```bash
git remote -v
```

## Branching Strategy

### Main Branches

- **main**: Production-ready code
- **develop**: Integration branch for next release
- **staging**: Staging environment code

### Feature Branches

Create feature branches from develop:

```bash
git checkout -b feature/your-feature-name
```

Naming convention:
- `feature/feature-name` - New features
- `bugfix/bug-name` - Bug fixes
- `hotfix/issue-name` - Critical production fixes
- `terraform/infrastructure-change` - Infrastructure changes

## Workflow

### 1. Start Working on a Feature

```bash
# Update develop branch
git checkout develop
git pull origin develop

# Create feature branch
git checkout -b feature/my-feature
```

### 2. Make Changes

```bash
# Stage changes
git add .

# Or stage specific files
git add path/to/file

# Commit changes
git commit -m "Add new feature: XYZ"
```

### Commit Message Guidelines

Format:
```
<type>(<scope>): <subject>

<body>

<footer>
```

Types:
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `perf`: Performance improvements
- `test`: Tests
- `chore`: Build process, dependencies, etc.
- `infra`: Infrastructure changes (Terraform, Ansible)
- `ci`: CI/CD changes

Examples:
```
feat(auth): Add two-factor authentication

fix(database): Correct connection timeout issue

docs(deployment): Update AWS deployment guide

infra(terraform): Add RDS backup configuration

ci(github): Add automated testing workflow
```

### 3. Push Feature Branch

```bash
git push origin feature/my-feature
```

### 4. Create Pull Request

1. Go to GitHub repository
2. Create Pull Request from `feature/my-feature` → `develop`
3. Add description of changes
4. Request reviewers
5. Wait for CI/CD pipeline to pass
6. Request code review

### 5. Code Review

Reviewers should:
- Check code quality and style
- Verify Terraform changes with `terraform plan`
- Ensure tests pass
- Validate Ansible playbooks

### 6. Merge Pull Request

After approval:

```bash
# Merge via GitHub UI, or locally:
git checkout develop
git pull origin develop
git merge feature/my-feature
git push origin develop
```

### 7. Delete Feature Branch

```bash
git branch -d feature/my-feature
git push origin --delete feature/my-feature
```

## Release Process

### Create Release Branch

```bash
git checkout -b release/v1.0.0
```

### Make Release Commits

```bash
# Update version numbers in files
git add .
git commit -m "chore(release): bump version to 1.0.0"
```

### Merge to Main

```bash
git checkout main
git pull origin main
git merge release/v1.0.0
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin main --tags
```

### Back-merge to Develop

```bash
git checkout develop
git merge release/v1.0.0
git push origin develop
```

### Delete Release Branch

```bash
git branch -d release/v1.0.0
git push origin --delete release/v1.0.0
```

## Hotfix Process

For critical production issues:

```bash
# Create hotfix from main
git checkout -b hotfix/critical-issue
# ... make fixes ...
git checkout main
git merge hotfix/critical-issue
git tag -a v1.0.1 -m "Hotfix version 1.0.1"
git push origin main --tags

# Back-merge to develop
git checkout develop
git merge hotfix/critical-issue
git push origin develop

# Clean up
git branch -d hotfix/critical-issue
```

## Handling Terraform Changes

### Review Terraform Changes

```bash
# Create feature branch
git checkout -b terraform/add-monitoring

# Make Terraform changes
# ...

# Plan changes
cd terraform
terraform plan

# Commit changes
git add .
git commit -m "infra(terraform): add CloudWatch monitoring"
git push origin terraform/add-monitoring
```

### PR Requirements for Infrastructure

1. **terraform plan output**: Include in PR description
2. **terraform validate**: Must pass
3. **terraform fmt**: Code must be formatted
4. **Risk assessment**: Document potential impacts
5. **Backup plan**: Document rollback procedure

## Handling Ansible Changes

### Test Playbooks Locally

```bash
# Validate syntax
ansible-playbook -i inventory.yml --syntax-check playbook.yml

# Dry-run mode
ansible-playbook -i inventory.yml playbook.yml --check

# Review changes before applying
ansible-playbook -i inventory.yml playbook.yml --check -v
```

## Conflicts Resolution

### Merge Conflicts

```bash
# When conflicts occur during pull
git status

# Edit conflicted files
# Marks: <<<<<<< HEAD | ======= | >>>>>>>

# After resolving
git add resolved-file
git commit -m "Resolve merge conflict"
```

### Terraform State Conflicts

Never commit `terraform.tfstate` files:

```bash
# Already in .gitignore
git rm --cached terraform/terraform.tfstate
```

## Useful Git Commands

```bash
# View commit history
git log --oneline -10

# View changes
git diff
git diff HEAD~1

# Stash changes
git stash
git stash pop

# Cherry-pick commits
git cherry-pick <commit-hash>

# Rebase
git rebase origin/develop

# Reset changes
git reset --hard HEAD~1

# View branch graph
git log --graph --oneline --all

# Search commits
git log --grep="keyword"
```

## CI/CD Integration

The `.github/workflows/deploy.yml` workflow:

1. **Tests code** on every push and PR
2. **Validates Terraform** on PRs
3. **Builds Docker image** on main
4. **Deploys infrastructure** on main
5. **Runs Ansible playbooks** to configure servers

### View Workflow Status

- GitHub Actions tab in repository
- Check-marks on commit in status bar

## Best Practices

1. **Commit Often**: Small, logical commits are easier to review
2. **Pull Before Push**: Update local history before pushing
3. **Use Meaningful Messages**: Help future maintainers understand changes
4. **Test Before Committing**: Run tests and linting locally
5. **Don't Force Push**: Especially on shared branches
6. **Create PRs for Review**: Even for minor changes
7. **Use .gitignore**: Keep secrets and build artifacts out
8. **Document Infrastructure**: Comment Terraform and Ansible code
9. **Version Tags**: Tag releases for easy rollbacks
10. **Clean Up Branches**: Delete merged branches promptly

## Reverting Changes

### Revert Last Commit (Keep Changes)

```bash
git reset --soft HEAD~1
```

### Revert Last Commit (Discard Changes)

```bash
git reset --hard HEAD~1
```

### Revert Published Commit

```bash
git revert <commit-hash>
git push origin main
```

## Tagging

### Create Tag

```bash
git tag -a v1.0.0 -m "Release version 1.0.0"
```

### Push Tags

```bash
git push origin --tags
```

### List Tags

```bash
git tag -l
```

## Common Scenarios

### Scenario: Forgot to Create Feature Branch

```bash
git checkout -b feature/my-feature
git push origin feature/my-feature
```

### Scenario: Need to Change Last Commit

```bash
git add .
git commit --amend --no-edit
git push origin feature/my-feature -f
```

### Scenario: Accidentally Committed to Wrong Branch

```bash
git reset --soft HEAD~1
git checkout -b correct-branch
git commit -m "your message"
```

## Resources

- [Pro Git Book](https://git-scm.com/book/en/v2)
- [Git Cheat Sheet](https://github.github.com/training-kit/downloads/github-git-cheat-sheet.pdf)
- [GitHub Flow Guide](https://guides.github.com/introduction/flow/)
- [Commit Message Conventions](https://www.conventionalcommits.org/)
