# JobsConnect System Architecture Diagram

## Simple Block Diagram Structure:

```
                    JOBSCONNECT SYSTEM ARCHITECTURE

┌─────────────────────────────────────────────────────────────────────┐
│                           USER INTERFACE                            │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   LANDING   │  │    JOBS     │  │   CONTACT   │  │   SIGN IN   │ │
│  │    PAGE     │  │   PORTAL    │  │    PAGE     │  │   REGISTER  │ │
│  │ index.php   │  │  jobs.php   │  │contact.php  │  │ signin.php  │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                        USER DASHBOARDS                              │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐                  │
│  │    ADMIN    │  │  EMPLOYER   │  │ JOB SEEKER  │                  │
│  │  DASHBOARD  │  │  DASHBOARD  │  │  DASHBOARD  │                  │
│  │adminAcc.php │  │employerAcc  │  │seekerDash   │                  │
│  └─────────────┘  └─────────────┘  └─────────────┘                  │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                      CORE FUNCTIONALITY                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │ JOB POSTING │  │ APPLICATION │  │ USER AUTH   │  │ PASSWORD    │ │
│  │ MANAGEMENT  │  │ PROCESSING  │  │ & SESSION   │  │ RESET       │ │
│  │ postjob.php │  │ applyJob    │  │ signin.php  │  │forgotPass   │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
│                                                                     │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │ ADMIN PANEL │  │ JOB SEARCH  │  │ EMAIL       │  │ SECURITY    │ │
│  │ MANAGEMENT  │  │ & FILTER    │  │ SYSTEM      │  │ VALIDATION  │ │
│  │ViewAppl.php │  │ jobs.php    │  │ SMTP        │  │ SQL Inject  │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                       DATABASE LAYER                                │
│                     MySQL Database (jobportal)                      │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │    admin    │  │  employer   │  │   seeker    │  │    post     │ │
│  │   table     │  │   table     │  │   table     │  │   table     │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
│                                                                     │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐                  │
│  │application  │  │password_    │  │  contact    │                  │
│  │   table     │  │  resets     │  │   table     │                  │
│  └─────────────┘  └─────────────┘  └─────────────┘                  │
└─────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌─────────────────────────────────────────────────────────────────────┐
│                      INFRASTRUCTURE                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │
│  │   APACHE    │  │    MySQL    │  │     PHP     │  │    ngrok    │ │
│  │ WEB SERVER  │  │  DATABASE   │  │  RUNTIME    │  │ PUBLIC URL  │ │
│  │  PORT 80    │  │ PORT 3306   │  │             │  │             │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘ │
│                                                                     │
│                    XAMPP LOCAL ENVIRONMENT                          │
└─────────────────────────────────────────────────────────────────────┘
```

## Data Flow:
**User Request → UI Layer → Core Logic → Database → Response**

## Key Features:
- **3 User Types**: Admin, Employer, Job Seeker
- **Job Management**: Post, Search, Apply, Manage
- **Security**: SQL Injection Prevention, Password Reset
- **Email System**: Application Notifications
- **Public Access**: ngrok tunnel for external access

## Technology Stack:
- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP)
- **Public Access**: ngrok