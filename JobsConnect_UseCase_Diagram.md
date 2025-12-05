# JobsConnect - Use Case Diagram

```
                    JobsConnect System Use Case Diagram

    ┌─────────────────────────────────────────────────────────────────────────────┐
    │                                                                             │
    │  ┌──────────────┐                                                          │
    │  │   Visitor    │                                                          │
    │  │ (Anonymous)  │                                                          │
    │  └──────┬───────┘                                                          │
    │         │                                                                  │
    │         ├─────────── View Landing Page                                     │
    │         ├─────────── Browse Job Listings                                   │
    │         ├─────────── Search Jobs                                           │
    │         ├─────────── Filter Jobs by Category                               │
    │         ├─────────── Filter Jobs by Industry                               │
    │         ├─────────── Register as Employer                                  │
    │         ├─────────── Register as Job Seeker                               │
    │         └─────────── Contact Company                                       │
    │                                                                             │
    │  ┌──────────────┐                                                          │
    │  │ Job Seeker   │                                                          │
    │  │   (User)     │                                                          │
    │  └──────┬───────┘                                                          │
    │         │                                                                  │
    │         ├─────────── Login/Logout                                          │
    │         ├─────────── View Job Details                                      │
    │         ├─────────── Apply for Jobs                                        │
    │         ├─────────── View Applied Jobs                                     │
    │         ├─────────── Update Profile                                        │
    │         ├─────────── Reset Password                                        │
    │         └─────────── Save Jobs                                             │
    │                                                                             │
    │  ┌──────────────┐                                                          │
    │  │  Employer    │                                                          │
    │  │              │                                                          │
    │  └──────┬───────┘                                                          │
    │         │                                                                  │
    │         ├─────────── Login/Logout                                          │
    │         ├─────────── Post New Job                                          │
    │         ├─────────── View Posted Jobs                                      │
    │         ├─────────── View Job Applicants                                   │
    │         ├─────────── Accept Applications                                   │
    │         ├─────────── Reject Applications                                   │
    │         ├─────────── Update Profile                                        │
    │         ├─────────── Delete Job Posts                                      │
    │         └─────────── Reset Password                                        │
    │                                                                             │
    │  ┌──────────────┐                                                          │
    │  │    Admin     │                                                          │
    │  │              │                                                          │
    │  └──────┬───────┘                                                          │
    │         │                                                                  │
    │         ├─────────── Login/Logout                                          │
    │         ├─────────── Manage All Users                                      │
    │         ├─────────── View All Job Posts                                    │
    │         ├─────────── Delete Any Job Post                                   │
    │         ├─────────── View All Applications                                 │
    │         ├─────────── Accept/Reject Applications                            │
    │         ├─────────── View System Statistics                                │
    │         ├─────────── Manage User Accounts                                  │
    │         └─────────── System Administration                                 │
    │                                                                             │
    └─────────────────────────────────────────────────────────────────────────────┘

## Actor Descriptions:

### Visitor (Anonymous User)
- Can browse the website without registration
- Can view job listings and company information
- Can register as either Employer or Job Seeker

### Job Seeker
- Registered user looking for employment
- Can apply for jobs and track applications
- Can manage their profile and qualifications

### Employer
- Registered company/recruiter
- Can post job openings and manage applications
- Can review and respond to job applications

### Admin
- System administrator with full access
- Can manage all users and job posts
- Has oversight of the entire system

## Key Use Cases:

1. **Job Management**: Post, view, edit, delete job listings
2. **Application Process**: Apply, review, accept/reject applications
3. **User Management**: Registration, login, profile management
4. **Search & Filter**: Find jobs by various criteria
5. **Administration**: System oversight and management
```