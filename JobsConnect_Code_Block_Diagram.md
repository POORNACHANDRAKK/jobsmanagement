# JobsConnect - Code-Based Block Diagram

```
                           JOBSCONNECT SYSTEM ARCHITECTURE
                                  (Code Structure)

┌─────────────────────────────────────────────────────────────────────────────────┐
│                              FRONTEND LAYER                                     │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │   LANDING   │  │    JOBS     │  │   CONTACT   │  │      NAVIGATION         │ │
│  │    PAGE     │  │   PORTAL    │  │    PAGE     │  │      SYSTEM             │ │
│  │ index.php   │  │  jobs.php   │  │contact.php  │  │ mainNavbar.php          │ │
│  │             │  │             │  │             │  │ navBar.php              │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                         AUTHENTICATION LAYER                                    │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │   SIGN IN   │  │  REGISTER   │  │  REGISTER   │  │    PASSWORD RESET       │ │
│  │   SYSTEM    │  │  EMPLOYER   │  │ JOB SEEKER  │  │      SYSTEM             │ │
│  │ signin.php  │  │registerEmp  │  │registerJob  │  │ forgotPassword.php      │ │
│  │             │  │ loyer.php   │  │ seeker.php  │  │ resetPassword.php       │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ MODAL AUTH  │  │ AUTHORIZE   │  │ AUTHORIZE   │  │    AUTHORIZE            │ │
│  │   SYSTEM    │  │   ADMIN     │  │  EMPLOYER   │  │    SEEKER               │ │
│  │signinEmp... │  │authorizeAdm │  │authorizeEmp │  │ authorizeSeeker.php     │ │
│  │ Modals.php  │  │ in.php      │  │ loyer.php   │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           USER DASHBOARD LAYER                                  │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │    ADMIN    │  │  EMPLOYER   │  │ JOB SEEKER  │  │      LOGOUT             │ │
│  │  DASHBOARD  │  │  DASHBOARD  │  │  DASHBOARD  │  │      SYSTEM             │ │
│  │adminAcc.php │  │employerAcc  │  │seekerAcc    │  │   logout.php            │ │
│  │             │  │ ount.php    │  │ ount.php    │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                         CORE BUSINESS LOGIC LAYER                               │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ JOB POSTING │  │ APPLICATION │  │ JOB SEARCH  │  │    JOB MANAGEMENT       │ │
│  │   SYSTEM    │  │ PROCESSING  │  │ & FILTER    │  │      SYSTEM             │ │
│  │ postjob.php │  │ applyJob    │  │  jobs.php   │  │   saveJob.php           │ │
│  │PostCreated  │  │ .php        │  │             │  │   deletePost.php        │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │APPLICATION  │  │ APPLICATION │  │   APPLIED   │  │    ADMIN MANAGEMENT     │ │
│  │ MANAGEMENT  │  │ DECISIONS   │  │    JOBS     │  │       SYSTEM            │ │
│  │ViewAppl.php │  │acceptApp    │  │Appliedjobs  │  │ ViewApplicantsAdmin.php │ │
│  │             │  │rejectApp    │  │ .php        │  │ update_admin.php        │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           UTILITY & HELPER LAYER                                │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │  CATEGORY   │  │  INDUSTRY   │  │ CONTACT     │  │    ADMIN CHECK          │ │
│  │  OPTIONS    │  │  OPTIONS    │  │ MAIL        │  │      SYSTEM             │ │
│  │categoryOpt  │  │industryOpt  │  │contact_mail │  │ check_admin.php         │ │
│  │ ions.php    │  │ ions.php    │  │ .php        │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │  FOOTER     │  │ SETUP       │  │             │  │                         │ │
│  │  SYSTEM     │  │ SCRIPTS     │  │             │  │                         │ │
│  │mainFooter   │  │setup_pass   │  │             │  │                         │ │
│  │ .php        │  │ word_reset  │  │             │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            DATABASE ACCESS LAYER                                │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────────────────────┐ │
│  │                        DATABASE CONNECTION                                  │ │
│  │                           connect.php                                       │ │
│  │                    (MySQL Connection Handler)                               │ │
│  └─────────────────────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                              DATABASE LAYER                                     │
├─────────────────────────────────────────────────────────────────────────────────┤
│                              MySQL Database (jobportal)                         │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │    admin    │  │  employer   │  │   seeker    │  │        post             │ │
│  │   table     │  │   table     │  │   table     │  │       table             │ │
│  │ (Users)     │  │ (Companies) │  │(Job Seekers)│  │    (Job Posts)          │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │application  │  │password_    │  │   contact   │  │      Database           │ │
│  │   table     │  │  resets     │  │   table     │  │      Files              │ │
│  │(Applications)│  │ (Tokens)    │  │ (Messages)  │  │ jobportal.sql           │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           FRONTEND ASSETS LAYER                                 │
├─────────────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │    CSS      │  │ JAVASCRIPT  │  │   IMAGES    │  │       FONTS             │ │
│  │   STYLES    │  │   SCRIPTS   │  │   ASSETS    │  │      ASSETS             │ │
│  │ css/ folder │  │ js/ folder  │  │ img/ folder │  │   fonts/ folder         │ │
│  │ Bootstrap   │  │ jQuery      │  │ Logos       │  │   Typography            │ │
│  │ Custom CSS  │  │ DataTables  │  │ Backgrounds │  │   Icons                 │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
│                                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────────┐ │
│  │ LIBRARIES   │  │    SCSS     │  │             │  │                         │ │
│  │ & PLUGINS   │  │   SOURCE    │  │             │  │                         │ │
│  │ lib/ folder │  │ scss/ folder│  │             │  │                         │ │
│  │ Owl Carousel│  │ Bootstrap   │  │             │  │                         │ │
│  │ Animate.css │  │ Source      │  │             │  │                         │ │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘

## Key File Relationships:

### Authentication Flow:
signin.php → authorizeAdmin/Employer/Seeker.php → Dashboard Pages

### Job Management Flow:
postjob.php → PostCreated.php → jobs.php → applyJob.php → ViewApplicants.php

### Admin Flow:
adminAccount.php → ViewApplicantsAdmin.php → acceptApplication/rejectApplication.php

### Password Reset Flow:
forgotPassword.php → resetPassword.php → setup_password_reset.php

### Data Flow:
All PHP files → connect.php → MySQL Database

## Security Features:
- Prepared SQL Statements (All PHP files)
- Input Validation & Sanitization
- Session Management (authorize*.php files)
- Password Reset Token System
- CSRF Protection

## Frontend Integration:
- Bootstrap Framework (CSS/JS)
- jQuery & DataTables (js/ folder)
- Responsive Design (CSS files)
- Modal System (signinEmployerModals.php)