# JobsConnect - System Block Diagram

```
                           JobsConnect System Architecture

    ┌─────────────────────────────────────────────────────────────────────────────┐
    │                          PRESENTATION LAYER                                 │
    ├─────────────────────────────────────────────────────────────────────────────┤
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐       │
    │  │   Landing   │  │    Jobs     │  │   Contact   │  │   Sign In   │       │
    │  │    Page     │  │   Portal    │  │    Form     │  │   Modals    │       │
    │  │ (index.php) │  │ (jobs.php)  │  │(contact.php)│  │(signin.php) │       │
    │  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘       │
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐                        │
    │  │   Admin     │  │  Employer   │  │ Job Seeker  │                        │
    │  │ Dashboard   │  │ Dashboard   │  │ Dashboard   │                        │
    │  │(adminAcc..) │  │(employerA..)│  │(seekerAcc..)│                        │
    │  └─────────────┘  └─────────────┘  └─────────────┘                        │
    │                                                                             │
    └─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
    ┌─────────────────────────────────────────────────────────────────────────────┐
    │                          BUSINESS LOGIC LAYER                              │
    ├─────────────────────────────────────────────────────────────────────────────┤
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐       │
    │  │    User     │  │    Job      │  │ Application │  │    Email    │       │
    │  │ Management  │  │ Management  │  │ Management  │  │   Service   │       │
    │  │             │  │             │  │             │  │             │       │
    │  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘       │
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐       │
    │  │ Registration│  │   Search    │  │    Filter   │  │    Auth     │       │
    │  │   Handler   │  │   Engine    │  │   System    │  │  Handler    │       │
    │  │             │  │             │  │             │  │             │       │
    │  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘       │
    │                                                                             │
    └─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
    ┌─────────────────────────────────────────────────────────────────────────────┐
    │                           DATA ACCESS LAYER                                │
    ├─────────────────────────────────────────────────────────────────────────────┤
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐       │
    │  │  Database   │  │   Session   │  │    File     │  │   Config    │       │
    │  │ Connection  │  │ Management  │  │   Upload    │  │   Files     │       │
    │  │(connect.php)│  │             │  │             │  │             │       │
    │  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘       │
    │                                                                             │
    └─────────────────────────────────────────────────────────────────────────────┘
                                        │
                                        ▼
    ┌─────────────────────────────────────────────────────────────────────────────┐
    │                            DATABASE LAYER                                  │
    ├─────────────────────────────────────────────────────────────────────────────┤
    │                                                                             │
    │                        MySQL Database (jobportal)                          │
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐       │
    │  │    admin    │  │  employer   │  │   seeker    │  │    post     │       │
    │  │   Table     │  │   Table     │  │   Table     │  │   Table     │       │
    │  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘       │
    │                                                                             │
    │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐                        │
    │  │ application │  │ totalposts  │  │totalactive  │                        │
    │  │   Table     │  │   Table     │  │users Table  │                        │
    │  └─────────────┘  └─────────────┘  └─────────────┘                        │
    │                                                                             │
    └─────────────────────────────────────────────────────────────────────────────┘

## Component Details:

### PRESENTATION LAYER
- **Frontend Pages**: HTML/CSS/JavaScript interfaces
- **Navigation**: Dynamic navbar based on user role
- **Modals**: Login/Registration forms
- **Responsive Design**: Bootstrap framework

### BUSINESS LOGIC LAYER
- **Authentication**: User login/logout/session management
- **Authorization**: Role-based access control
- **Job Processing**: CRUD operations for job posts
- **Application Handling**: Job application workflow
- **Search & Filter**: Job search functionality
- **Email Services**: Password reset & notifications

### DATA ACCESS LAYER
- **Database Abstraction**: MySQLi prepared statements
- **Session Management**: PHP session handling
- **Security**: Input validation & sanitization
- **Configuration**: Database connection settings

### DATABASE LAYER
- **MySQL Database**: Relational data storage
- **Tables**: Users, jobs, applications, statistics
- **Relationships**: Foreign key constraints
- **Indexing**: Optimized queries

## Data Flow:
1. User interacts with Presentation Layer
2. Request processed by Business Logic Layer
3. Data accessed through Data Access Layer
4. Information stored/retrieved from Database Layer
5. Response flows back through all layers to user
```