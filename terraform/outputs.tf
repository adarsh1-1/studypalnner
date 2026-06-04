output "vpc_id" {
  description = "ID of the VPC"
  value       = aws_vpc.main.id
}

output "web_server_public_ip" {
  description = "Public IP of the web server"
  value       = aws_eip.web[0].public_ip
}

output "web_server_instance_id" {
  description = "Instance ID of the web server"
  value       = aws_instance.web[0].id
}

output "db_endpoint" {
  description = "RDS database endpoint"
  value       = aws_db_instance.main.endpoint
}

output "db_address" {
  description = "RDS database address"
  value       = aws_db_instance.main.address
}

output "db_port" {
  description = "RDS database port"
  value       = aws_db_instance.main.port
}

output "application_url" {
  description = "URL to access the application"
  value       = "http://${aws_eip.web[0].public_ip}"
}

output "rds_security_group_id" {
  description = "Security group ID for RDS"
  value       = aws_security_group.db.id
}

output "web_security_group_id" {
  description = "Security group ID for web server"
  value       = aws_security_group.web.id
}
