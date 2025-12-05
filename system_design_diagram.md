# JobsConnect System Design - Block Diagram

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                                 PRESENTATION LAYER                               │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │   Landing   │  │   Jobs      │  │   Contact   │  │    Authentication       │ │
│  │   Page      │  │   Portal    │  │   Page      │  │    (Login/Register)     │ │
│  │ (index.php) │  │ (jobs.php)  │  │(contact.php)│  │  (signin/register.php)  │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                              USER INTERFACE LAYER                               │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │    Admin    │  │  Employer   │  │ Job Seeker  │  │    Navigation &         │ │
│  │  Dashboard  │  │  Dashboard  │  │  Dashboard  │  │    Modal System         │ │
│  │(adminAcc..) │  │(employerAcc)│  │(seekerDash) │  │  (navBar/modals.php)    │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                             APPLICATION LOGIC LAYER                             │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ Job Posting │  │ Application │  │ User Auth   │  │   Password Reset        │ │
│  │ Management  │  │ Processing  │  │ & Session   │  │   & Email System        │ │
│  │(postjob.php)│  │(applyJob..) │  │(signin.php) │  │(forgotPassword.php)     │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ Admin Panel │  │ Job Search  │  │ File Upload │  │   Security & Input      │ │
│  │ Management  │  │ & Filtering │  │ & Profile   │  │   Validation System     │ │
│  │(ViewAppl..) │  │(jobs.php)   │  │ Management  │  │  (Prepared Statements)  │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                               DATA ACCESS LAYER                                 │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │  Database   │  │   Session   │  │ File System │  │    Email Service        │ │
│  │ Connection  │  │ Management  │  │  (Images/   │  │   (SMTP/Mail)           │ │
│  │(connect.php)│  │   (PHP)     │  │  Documents) │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                                DATABASE LAYER                                   │
├─────────────────────────────────────────────────────────────────────────────────┤
│                              MySQL Database (jobportal)                         │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │   admin     │  │  employer   │  │   seeker    │  │        post             │ │
│  │   table     │  │   table     │  │   table     │  │       table             │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ application │  │ password_   │  │   contact   │  │      Additional         │ │
│  │   table     │  │  resets     │  │   table     │  │      Tables             │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                              INFRASTRUCTURE LAYER                               │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │   Apache    │  │    MySQL    │  │     PHP     │  │       ngrok             │ │
│  │  Web Server │  │  Database   │  │  Runtime    │  │   (Public Access)       │ │
│  │   (Port 80) │  │(Port 3306)  │  │             │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│                            XAMPP Local Development Environment                   │
└─────────────────────────────────────────────────────────────────────────────────┘

## Data Flow:
1. User → Presentation Layer → UI Layer → Application Logic
2. Application Logic → Data Access Layer → Database Layer
3. Database Layer → Data Access Layer → Application Logic → UI Layer → User

## Security Features:
- Prepared SQL Statements (SQL Injection Prevention)
- Input Validation & Sanitization
- Session Management
- Password Reset Token System
- Email Verification System

## Key Components:
- Multi-user Authentication (Admin, Employer, Job Seeker)
- Job Posting & Application System
- Email Notification System
- File Upload Management
- Search & Filter Functionality
- Admin Panel for Management