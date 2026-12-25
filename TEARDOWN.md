# AWS Resource Teardown Checklist

Delete resources in **reverse order** when finished to avoid dependency errors and unexpected charges:

- [ ] **Step 9:** CloudWatch Alarms
- [ ] **Step 9:** Auto Scaling Group (set desired/min/max to 0, then delete)
- [ ] **Step 9:** Application Load Balancer & Target Group
- [ ] **Step 9:** Launch Template & Custom AMI (+ associated EBS Snapshots)
- [ ] **Step 7:** IAM OIDC Identity Provider & GitHub Actions Deploy Role
- [ ] **Step 6:** EC2 Instance Profile / IAM Role for S3 & SSM
- [ ] **Step 5:** RDS MySQL Instance (disable deletion protection, skip final snapshot)
- [ ] **Step 4:** EC2 Instance(s) (Terminate, do not just Stop)
- [ ] **Step 6 & 8:** S3 Buckets (Empty buckets first, then delete)
- [ ] **Step 4 & 5:** Security Groups (delete custom groups after instances/RDS are gone)
- [ ] **Step 4:** EC2 Key Pair
