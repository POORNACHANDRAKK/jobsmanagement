# JobsConnect System Flowchart

```
                           JOBSCONNECT SYSTEM FLOWCHART

                                    START
                                      │
                                      ▼
                              ┌─────────────┐
                              │   LANDING   │
                              │    PAGE     │
                              │ (index.php) │
                              └─────────────┘
                                      │
                                      ▼
                              ┌─────────────┐
                              │   USER      │
                              │  CHOOSES    │
                              │   ACTION    │
                              └─────────────┘
                                      │
                    ┌─────────────────┼─────────────────┐
                    │                 │                 │
                    ▼                 ▼                 ▼
            ┌─────────────┐   ┌─────────────┐   ┌─────────────┐
            │   BROWSE    │   │   SIGN IN   │   │   CONTACT   │
            │    JOBS     │   │  REGISTER   │   │     US      │
            │ (jobs.php)  │   │             │   │(contact.php)│
            └─────────────┘   └─────────────┘   └─────────────┘
                    │                 │                 │
                    │                 ▼                 ▼
                    │         ┌─────────────┐   ┌─────────────┐
                    │         │  USER TYPE  │   │   SEND      │
                    │         │  SELECTION  │   │  MESSAGE    │
                    │         │             │   │             │
                    │         └─────────────┘   └─────────────┘
                    │                 │                 │
                    │     ┌───────────┼───────────┐     │
                    │     │           │           │     │
                    │     ▼           ▼           ▼     │
                    │ ┌─────────┐ ┌─────────┐ ┌─────────┐ │
                    │ │  ADMIN  │ │EMPLOYER │ │ SEEKER  │ │
                    │ │ SIGNIN  │ │ SIGNIN  │ │ SIGNIN  │ │
                    │ │         │ │         │ │         │ │
                    │ └─────────┘ └─────────┘ └─────────┘ │
                    │     │           │           │     │
                    │     ▼           ▼           ▼     │
                    │ ┌─────────┐ ┌─────────┐ ┌─────────┐ │
                    │ │ ADMIN   │ │EMPLOYER │ │ SEEKER  │ │
                    │ │DASHBOARD│ │DASHBOARD│ │DASHBOARD│ │
                    │ │         │ │         │ │         │ │
                    │ └─────────┘ └─────────┘ └─────────┘ │
                    │     │           │           │     │
                    │     ▼           ▼           ▼     │
                    │ ┌─────────┐ ┌─────────┐ ┌─────────┐ │
                    │ │ MANAGE  │ │  POST   │ │ SEARCH  │ │
                    │ │  JOBS   │ │  JOBS   │ │  JOBS   │ │
                    │ │ USERS   │ │ MANAGE  │ │ APPLY   │ │
                    │ │         │ │ APPLIC. │ │         │ │
                    │ └─────────┘ └─────────┘ └─────────┘ │
                    │                         │           │
                    └─────────────────────────┘           │
                                      │                   │
                                      ▼                   │
                              ┌─────────────┐             │
                              │   APPLY     │             │
                              │   FOR JOB   │             │
                              │(applyJob.php)│             │
                              └─────────────┘             │
                                      │                   │
                                      ▼                   │
                              ┌─────────────┐             │
                              │   EMAIL     │             │
                              │ NOTIFICATION│             │
                              │   SENT      │             │
                              └─────────────┘             │
                                      │                   │
                                      ▼                   │
                              ┌─────────────┐             │
                              │  EMPLOYER   │             │
                              │  REVIEWS    │             │
                              │ APPLICATION │             │
                              └─────────────┘             │
                                      │                   │
                              ┌───────┴───────┐           │
                              │               │           │
                              ▼               ▼           │
                      ┌─────────────┐ ┌─────────────┐     │
                      │   ACCEPT    │ │   REJECT    │     │
                      │ APPLICATION │ │ APPLICATION │     │
                      │             │ │             │     │
                      └─────────────┘ └─────────────┘     │
                              │               │           │
                              └───────┬───────┘           │
                                      │                   │
                                      ▼                   │
                              ┌─────────────┐             │
                              │   EMAIL     │             │
                              │ NOTIFICATION│             │
                              │  TO SEEKER  │             │
                              └─────────────┘             │
                                      │                   │
                                      ▼                   │
                              ┌─────────────┐             │
                              │    END      │◄────────────┘
                              │  PROCESS    │
                              │             │
                              └─────────────┘

## AUTHENTICATION FLOWCHART

                                    START
                                      │
                                      ▼
                              ┌─────────────┐
                              │   SIGNIN    │
                              │   ATTEMPT   │
                              │ (signin.php)│
                              └─────────────┘
                                      │
                                      ▼
                              ┌─────────────┐
                              │  VALIDATE   │
                              │ CREDENTIALS │
                              │             │
                              └─────────────┘
                                      │
                              ┌───────┴───────┐
                              │               │
                              ▼               ▼
                      ┌─────────────┐ ┌─────────────┐
                      │   VALID     │ │  INVALID    │
                      │ CREDENTIALS │ │ CREDENTIALS │
                      │             │ │             │
                      └─────────────┘ └─────────────┘
                              │               │
                              ▼               ▼
                      ┌─────────────┐ ┌─────────────┐
                      │  CHECK      │ │   SHOW      │
                      │ USER TYPE   │ │   ERROR     │
                      │             │ │  MESSAGE    │
                      └─────────────┘ └─────────────┘
                              │               │
                    ┌─────────┼─────────┐     │
                    │         │         │     │
                    ▼         ▼         ▼     │
            ┌─────────┐ ┌─────────┐ ┌─────────┐ │
            │  ADMIN  │ │EMPLOYER │ │ SEEKER  │ │
            │ SESSION │ │ SESSION │ │ SESSION │ │
            │         │ │         │ │         │ │
            └─────────┘ └─────────┘ └─────────┘ │
                    │         │         │     │
                    ▼         ▼         ▼     │
            ┌─────────┐ ┌─────────┐ ┌─────────┐ │
            │ ADMIN   │ │EMPLOYER │ │ SEEKER  │ │
            │REDIRECT │ │REDIRECT │ │REDIRECT │ │
            │         │ │         │ │         │ │
            └─────────┘ └─────────┘ └─────────┘ │
                                              │
                                              ▼
                                      ┌─────────────┐
                                      │   RETURN    │
                                      │  TO LOGIN   │
                                      │             │
                                      └─────────────┘

## PASSWORD RESET FLOWCHART

                                    START
                                      │
                                      ▼
                              ┌─────────────┐
                              │   FORGOT    │
                              │  PASSWORD   │
                              │   CLICK     │
                              └─────────────┘
                                      │
                                      ▼
                              ┌─────────────┐
                              │   ENTER     │
                              │   EMAIL     │
                              │  ADDRESS    │
                              └─────────────┘
                                      │
                                      ▼
                              ┌─────────────┐
                              │  VALIDATE   │
                              │   EMAIL     │
                              │             │
                              └─────────────┘
                                      │
                              ┌───────┴───────┐
                              │               │
                              ▼               ▼
                      ┌─────────────┐ ┌─────────────┐
                      │   EMAIL     │ │   EMAIL     │
                      │   FOUND     │ │ NOT FOUND   │
                      │             │ │             │
                      └─────────────┘ └─────────────┘
                              │               │
                              ▼               ▼
                      ┌─────────────┐ ┌─────────────┐
                      │  GENERATE   │ │   SHOW      │
                      │   TOKEN     │ │   ERROR     │
                      │             │ │             │
                      └─────────────┘ └─────────────┘
                              │
                              ▼
                      ┌─────────────┐
                      │   SEND      │
                      │ RESET LINK  │
                      │             │
                      └─────────────┘
                              │
                              ▼
                      ┌─────────────┐
                      │   USER      │
                      │  CLICKS     │
                      │   LINK      │
                      └─────────────┘
                              │
                              ▼
                      ┌─────────────┐
                      │  VALIDATE   │
                      │   TOKEN     │
                      │             │
                      └─────────────┘
                              │
                      ┌───────┴───────┐
                      │               │
                      ▼               ▼
              ┌─────────────┐ ┌─────────────┐
              │   VALID     │ │  INVALID/   │
              │   TOKEN     │ │  EXPIRED    │
              │             │ │   TOKEN     │
              └─────────────┘ └─────────────┘
                      │               │
                      ▼               ▼
              ┌─────────────┐ ┌─────────────┐
              │   SHOW      │ │   SHOW      │
              │ RESET FORM  │ │   ERROR     │
              │             │ │             │
              └─────────────┘ └─────────────┘
                      │
                      ▼
              ┌─────────────┐
              │   UPDATE    │
              │  PASSWORD   │
              │             │
              └─────────────┘
                      │
                      ▼
              ┌─────────────┐
              │   SUCCESS   │
              │  MESSAGE    │
              │             │
              └─────────────┘

## Key Decision Points:
- User Authentication (Valid/Invalid)
- User Type Selection (Admin/Employer/Seeker)
- Job Application (Accept/Reject)
- Email Validation (Found/Not Found)
- Token Validation (Valid/Invalid/Expired)

## Process Files:
- Main Flow: index.php → signin.php → Dashboard
- Job Flow: jobs.php → applyJob.php → ViewApplicants.php
- Auth Flow: signin.php → authorize*.php → Account pages
- Reset Flow: forgotPassword.php → resetPassword.php