# Heritage AR System - Component Architecture

## System Architecture Diagram

```
┌═════════════════════════════════════════════════════════════════════════╗
│                     HERITAGE AR TRAIL SYSTEM                            │
└═════════════════════════════════════════════════════════════════════════┘

                          DOCKER ENVIRONMENT
    ┌──────────────────────────────────────────────────────────────────┐
    │                                                                  │
    │  ┌───────────────────┐  ┌──────────────┐  ┌──────────────────┐  │
    │  │   WEB APP         │  │  DATABASE    │  │  PHPMYADMIN      │  │
    │  │   (PHP 8.2)       │  │  (MySQL 8.0) │  │  Management      │  │
    │  │   :8080           │  │  :3306       │  │  :8081           │  │
    │  │   Apache+PHP      │  │              │  │                  │  │
    │  └─────────┬─────────┘  └────────┬─────┘  └────────┬─────────┘  │
    │            │                     │                  │            │
    │            └─────────────────────┼──────────────────┘            │
    │                          Heritage Network                        │
    │                                                                  │
    └──────────────────────────────────────────────────────────────────┘


                    WEB APPLICATION STRUCTURE
    ┌──────────────────────────────────────────────────────────────────┐
    │                                                                  │
    │  FRONTEND LAYER                                                  │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  Landing Page (index.php)                              │    │
    │  │  ├─ Hero Section                                        │    │
    │  │  ├─ Navigation                                          │    │
    │  │  └─ Links to Features                                  │    │
    │  │                                                         │    │
    │  │  Map View (map.php)                 AR View (ar.php)   │    │
    │  │  ├─ Leaflet.js Integration          ├─ A-Frame Setup   │    │
    │  │  ├─ Interactive Map                 ├─ AR.js GPS       │    │
    │  │  └─ Site Markers                    └─ 3D Models       │    │
    │  │                                                         │    │
    │  │  Auth Layer                                             │    │
    │  │  ├─ login.php (User)     ├─ admin/login.php (Admin)   │    │
    │  │  ├─ register.php         ├─ admin/index.php (Dashboard)│    │
    │  │  └─ dashboard.php        └─ Logout handling            │    │
    │  │                                                         │    │
    │  │  Other Pages                                            │    │
    │  │  ├─ about.php            ├─ contact.php                │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                         ↓                                        │
    │  MIDDLEWARE LAYER                                                │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  Session Management                                     │    │
    │  │  CSRF Token Validation                                  │    │
    │  │  Input Sanitization                                     │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                         ↓                                        │
    │  BUSINESS LOGIC LAYER                                            │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  includes/functions.php          includes/User.php      │    │
    │  │  ├─ Environment loading          ├─ User authentication│    │
    │  │  ├─ CSRF utilities               ├─ User registration │    │
    │  │  ├─ Input validation             ├─ Profile management │    │
    │  │  └─ Auth checking                └─ Password hashing   │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                         ↓                                        │
    │  DATA ACCESS LAYER                                               │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  includes/Database.php                                  │    │
    │  │  ├─ Connection Management (Singleton)                   │    │
    │  │  ├─ Query Execution (Prepared Statements)              │    │
    │  │  ├─ Methods: query, select, selectOne                 │    │
    │  │  ├─ Methods: insert, update, delete                   │    │
    │  │  ├─ Transaction Support                                │    │
    │  │  └─ Error Handling                                      │    │
    │  │                                                         │    │
    │  │  includes/DatabaseSQLite.php (Alternative)             │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                         ↓                                        │
    │  DATABASE LAYER (❌ MISSING SCHEMA)                              │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  Tables (NOT CREATED - CRITICAL ISSUE):                 │    │
    │  │  ├─ categories                                          │    │
    │  │  ├─ heritage_sites                                      │    │
    │  │  └─ users                                               │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                                                                  │
    │  API ENDPOINTS                                                   │
    │  ┌─────────────────────────────────────────────────────────┐    │
    │  │  GET /get_sites.php                                     │    │
    │  │  └─ Returns: [{"id", "name", "lat", "lon", ...}]       │    │
    │  └─────────────────────────────────────────────────────────┘    │
    │                                                                  │
    └──────────────────────────────────────────────────────────────────┘


               DATA FLOW - USER VISITING LANDING PAGE
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  1. Browser requests http://localhost:8080/index.php          │
    │                    ↓                                          │
    │  2. PHP loads config.php (or local-config.php)                │
    │                    ↓                                          │
    │  3. Environment variables loaded from .env                   │
    │                    ↓  (⚠️ DB_HOST=localhost FAILS FOR DOCKER)   │
    │  4. Database connection attempted (but fails in Docker)       │
    │                    ↓                                          │
    │  5. HTML rendered with Bootstrap styling                      │
    │                    ↓                                          │
    │  6. Browser displays landing page                             │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘


              DATA FLOW - VIEWING HERITAGE SITES (MAP)
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  1. Browser loads map.php                                    │
    │                    ↓                                          │
    │  2. JavaScript calls /get_sites.php (AJAX)                   │
    │                    ↓                                          │
    │  3. get_sites.php connects to Database (❌ TABLES MISSING)     │
    │                    ↓                                          │
    │  4. SELECT query attempts to fetch from heritage_sites       │
    │                    ↓ (Query fails - table doesn't exist)      │
    │  5. JSON error response returned                              │
    │                    ↓                                          │
    │  6. Map displays but no markers                               │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘


              DEPENDENCY GRAPH - FILE HIERARCHY
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  index.php, map.php, ar.php, etc.                             │
    │  └─ require_once 'config.php'                                 │
    │     ├─ require_once 'includes/functions.php'                  │
    │     │  ├─ loadEnv()      - loads .env                         │
    │     │  └─ env()          - reads environment                  │
    │     │                                                         │
    │     └─ Defines DB_HOST, DB_USER, etc. (⚠️ WRONG FOR DOCKER)   │
    │                                                               │
    │  admin/index.php                                              │
    │  └─ require_once '../config.php'                              │
    │     └─ new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME)       │
    │        └─ Connection fails in Docker                          │
    │                                                               │
    │  login.php                                                    │
    │  └─ require_once 'includes/User.php'                          │
    │     └─ $user->authenticate()                                 │
    │        └─ Uses Database::getInstance()                       │
    │           └─ new Database() (⚠️ Connection issue)             │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘


         EXTERNAL DEPENDENCIES (CDN-BASED - WORKING ✅)
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  Bootstrap 5.3.0                                              │
    │  └─ CSS & JS from CDN                                         │
    │                                                               │
    │  Leaflet.js 1.9.4                                             │
    │  └─ Interactive maps                                          │
    │                                                               │
    │  A-Frame 1.2.0                                                │
    │  └─ AR Experience framework                                   │
    │                                                               │
    │  AR.js 3.4.2                                                  │
    │  └─ GPS-based augmented reality                               │
    │                                                               │
    │  Bootstrap Icons 1.10.0                                       │
    │  └─ Icon set                                                  │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘


        CRITICAL ISSUE FLOW - DATABASE INITIALIZATION
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  docker-compose up  --build                                   │
    │           ↓                                                   │
    │  MySQL starts & runs docker/mysql/init.sql                   │
    │           ↓                                                   │
    │  ❌ PROBLEM: No CREATE TABLE statements!                      │
    │           ↓                                                   │
    │  INSERT INTO categories ... FAILS (table doesn't exist)       │
    │  INSERT INTO heritage_sites ... FAILS (table doesn't exist)   │
    │           ↓                                                   │
    │  Database initialized but with NO TABLES                      │
    │           ↓                                                   │
    │  Application tries to query → ERROR: Table doesn't exist      │
    │           ↓                                                   │
    │  System shows as "running" but completely broken              │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘


                  SECURITY ARCHITECTURE
    ┌───────────────────────────────────────────────────────────────┐
    │                                                               │
    │  INPUT VALIDATION (includes/functions.php)                   │
    │  ├─ htmlspecialchars() - XSS prevention                       │
    │  ├─ trim() - Whitespace removal                               │
    │  └─ Type casting - Type safety                                │
    │           ↓                                                   │
    │  DATA PROCESSING (includes/User.php)                          │
    │  ├─ password_hash() - Secure hashing                          │
    │  └─ password_verify() - Safe comparison                       │
    │           ↓                                                   │
    │  DATABASE QUERIES (includes/Database.php)                     │
    │  ├─ Prepared Statements - SQL injection prevention            │
    │  ├─ Parameterized queries - Type safety                       │
    │  └─ Error handling - Information disclosure prevention        │
    │           ↓                                                   │
    │  SESSION MANAGEMENT (includes/functions.php)                  │
    │  ├─ CSRF tokens - Cross-site request forgery prevention       │
    │  ├─ Session validation - Replay attack prevention             │
    │  └─ Auth checks - Unauthorized access prevention              │
    │                                                               │
    └───────────────────────────────────────────────────────────────┘
```

---

## File Relationships

### Configuration Files
```
config.php
├─ Loads: local-config.php (if exists)
├─ Loads: includes/functions.php
├─ Uses: .env file
└─ Defines: All constants (DB_HOST, etc.)
```

### Frontend Entry Points
```
index.php        (Landing page)
├─ config.php
├─ bootstrap.css (CDN)
└─ JavaScript (inline)

map.php          (Map interface)
├─ config.php
├─ leaflet.js (CDN)
└─ get_sites.php (AJAX call)

ar.php           (AR Experience)
├─ config.php
├─ a-frame.js (CDN)
└─ ar.js (CDN)

login.php        (Authentication)
├─ config.php
├─ includes/User.php
└─ Session handling
```

### Backend Processing
```
get_sites.php    (JSON API)
├─ config.php
├─ Database::getInstance()
└─ SELECT FROM heritage_sites

admin/index.php  (Admin Dashboard)
├─ config.php
├─ Session check
├─ Database operations
└─ File handling
```

---

## Critical Dependencies

```mermaid
graph TD
    A[All PHP Files] -->|require| B[config.php]
    B -->|require| C[includes/functions.php]
    C -->|uses| D[.env file]
    B -->|defines| E[DB_HOST=localhost ❌]
    D -->|loads| E
    
    F[get_sites.php] -->|uses| G[Database class]
    G -->|connects to| H[MySQL DB]
    G -->|needs| I[heritage_sites table ❌]
    
    J[login.php] -->|uses| K[User class]
    K -->|uses| G
    K -->|needs| L[users table ❌]
    
    M[admin/index.php] -->|uses| G
    M -->|needs| I
```

---

## Issue Cascade

```
Problem: .env has wrong DB_HOST
├─ docker-compose.yml defines service as 'db'
├─ .env has 'localhost'
├─ Docker network can't resolve 'localhost'
└─ Connection strings: "Connection refused" or "Host not found"

Problem: init.sql has no CREATE TABLE
├─ MySQL starts successfully
├─ Database 'heritage_db' created
├─ INSERT statements try to run
├─ Tables don't exist → INSERT fails silently
├─ Database appears initialized but empty
└─ Application queries fail: "Table doesn't exist"
```

---

## What Works vs. What's Broken

### ✅ Working
- Frontend pages load (static content)
- CSS and JavaScript from CDN
- PHP syntax and logic is correct
- Database connection class is complete
- Security measures implemented
- Docker infrastructure configured

### ⚠️ Partially Working
- API endpoints (structure is correct but queries fail)
- Admin dashboard (loads but can't query DB)
- Authentication (logic correct but DB fails)

### ❌ Broken
- Any page that queries the database
- Map display (no sites to show)
- Admin CRUD operations
- User authentication
- Site search/filtering

---

*Architecture Documentation Complete*
*Generated: April 15, 2026*
