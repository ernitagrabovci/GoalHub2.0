# GoalHub — Complete Football Club Management Platform

## Overview

GoalHub is an all-in-one, multi-role football club management platform built with Laravel 11 and designed to streamline every aspect of running a professional football club. From player registrations and medical records to training sessions, match analysis, financial tracking, and team communication — GoalHub brings everything into one clean, modern dashboard.

The platform supports 5 distinct user roles, each with their own customized dashboard, permissions, and workflow: **Administrator**, **Trainer (Coach)**, **Player**, **Parent/Guardian**, and **Financier**. Every role sees exactly what they need and nothing more.

---

## Why GoalHub?

Most football clubs still manage their operations through a chaotic mix of spreadsheets, WhatsApp groups, paper documents, and separate accounting software. GoalHub replaces all of that with a centralized, real-time platform that every stakeholder can access from any device.

Whether you are a club director trying to get a bird's-eye view of finances and player status, a coach planning tomorrow's training session, a player checking your schedule and ratings, a parent tracking your child's progress, or a financial officer managing membership fees — GoalHub has a dedicated space for you.

---

## Tech Stack

- **Backend:** Laravel 11 (PHP 8.3+)
- **Frontend:** Blade Templating + Tailwind CSS + Alpine.js
- **Database:** MySQL 8.0+
- **Authentication:** Laravel Sanctum
- **Localization:** Albanian (SQ) and English (EN) with 1,800+ translation keys

---

## Key Features by Role

### Administrator — Full Club Control

The administrator dashboard is the command center of the club. From here, you can:

- **Player Management:** Register new players, maintain detailed profiles (personal info, position, jersey number, contract dates, FFK license), track health status, and manage documents
- **Team Management:** Create and manage multiple teams (First Team, U21, U17, U15, U13), assign coaches, and track team statistics
- **User Management:** Create accounts for all roles (trainers, players, parents, financiers), manage roles and permissions, approve or block accounts
- **Financial Oversight:** View club-wide revenue and expenses, monitor membership fee statuses (paid, unpaid, delayed, critical), and generate financial reports
- **Medical Records:** Track player injuries with detailed records including injury type, treatment plans, expected return dates, and automatic health status updates
- **Match Management:** Schedule matches, record results, track goals and assists, manage lineups
- **Club Settings:** Configure club profile, season management, training fields, notification preferences, and security settings
- **Communication Center:** Send notifications, direct messages, and manage communication channels
- **Reports & Exports:** Generate player reports, match reports, financial reports, and activity logs with export capabilities

### Trainer (Coach) — Training & Match Day Tools

The trainer dashboard is built for daily coaching operations:

- **Training Sessions:** Create and manage training sessions with type classification (tactical, physical, recovery, regular), track attendance with player confirmation
- **Match Management:** Schedule matches, set lineups with tactical formations, record match results, track player statistics (goals, assists, minutes played, cards)
- **Medical Reporting:** Register player injuries directly from the field — automatically updates player health status and notifies administrators
- **Player Ratings:** Evaluate players across 5 criteria: Technique, Physical, Tactics, Consistency, and Teamwork
- **Tactical Whiteboard:** 2D tactical board for drawing formations, player positions, and training drills — save and replay tactical scenarios
- **Academy Library:** Upload and share training videos, drills, and PDF resources with players
- **Team Management:** View player profiles, attendance history, and season statistics for assigned teams
- **AI Tactical Analysis:** Generate AI-powered tactical analysis of team strengths and weaknesses

### Player — My Performance Hub

Each player gets a personal dashboard focused on their own development:

- **Personal Profile:** View complete profile including position, jersey number, contract info, and health status
- **Training Schedule:** Upcoming training sessions with one-click attendance confirmation
- **Performance Ratings:** View coach ratings across all 5 criteria with historical trends
- **Match History:** Full match history with personal statistics
- **Injury Records:** Personal medical records and rehabilitation status
- **Tactical Board Access:** View coach-created tactical plans and formations
- **Academy Access:** Browse training resources shared by coaches (videos, PDFs, drills)
- **Communication:** Direct messaging with coaches and administrators, team channels and group chats
- **Notifications:** Real-time notifications for schedule changes, new ratings, and club announcements

### Parent / Guardian — Stay Connected to Your Child's Journey

Parents have read-only access to their child's football development:

- **Child Profile:** View complete player profile, statistics, and season progress
- **Training Attendance:** Monitor training attendance and confirmations
- **Match Participation:** Track match schedules, results, and child's performance
- **Coach Ratings:** View all coach evaluations across every criterion
- **Financial Status:** Check membership fee status and payment due dates
- **Communication:** Direct messaging with coaches and administrators
- **Notifications:** Receive club updates and important announcements

### Financier — Financial Management

The finance role handles all monetary aspects of the club:

- **Fee Management:** Track membership fees across all players with 4 status levels (paid, unpaid, delayed, critical)
- **Payment Registration:** Register payments with multiple methods (cash, bank transfer, card) — each method captures specific proof documents (invoice numbers, transaction numbers, authorization codes)
- **Expense Tracking:** Record and categorize club expenses
- **Financial Dashboard:** Real-time view of monthly revenue, expenses, balance, and overdue fees
- **Financial Reports:** Generate monthly and yearly financial reports with export options

---

## Smart Automation

GoalHub includes intelligent automation that reduces manual work:

- **Injury → Status Update:** When a trainer registers an injury, the player's health status updates automatically (active → injured → rehabilitation → recovered)
- **Fee Status Escalation:** Membership fees automatically escalate from "unpaid" to "delayed" (past due date) to "critical" (30+ days overdue)
- **Admin Notifications:** Critical events (injuries, overdue fees, new registrations) trigger automatic notifications to administrators
- **Queued Jobs:** Nightly cron jobs handle fee status updates and notification dispatch

---

## Visual Design

GoalHub features a modern, dark-themed admin interface with:
- A polished top navigation bar with module tabs for quick switching between sections
- A context-aware sidebar that shows sub-navigation for the active module
- Color-coded status indicators (green for active/paid, red for injured/critical, orange for warning)
- Stat cards with live counts and mini-charts
- Responsive design that works on desktop and tablet
- Smooth animations and transitions throughout

---

## Language Support

The platform is fully bilingual — Albanian (SQ) and English (EN) — with a one-click language switcher in the top navigation bar. Over 1,800 translation keys ensure every label, button, and message appears in the correct language.

---

## The Problem GoalHub Solves

Before GoalHub, club management meant:
- Player registrations lost in paper files
- Training attendance tracked on printed sheets
- Injury reports stuck in WhatsApp messages
- Membership fees followed up via phone calls
- Coach ratings written in notebooks
- Parents calling to ask about schedules
- Financial records scattered across Excel files

**GoalHub replaces all of that with one login.**

---

## Who Is GoalHub For?

- Football clubs with multiple age groups (First Team through youth academy)
- Club administrators who need full operational control
- Coaches and technical staff managing daily training and matches
- Players who want to track their own development
- Parents who want transparency into their child's progress
- Financial officers managing club revenues and fees

---

## Built With

- **Framework:** Laravel 11
- **Frontend:** Blade, Tailwind CSS 3, Alpine.js 3
- **Database:** MySQL
- **Auth:** Laravel Sanctum
- **Icons:** Custom inline SVG icons
- **Typography:** Inter / Segoe UI system font stack

---

## Current Status

GoalHub is fully built and operational with:
- 13 database tables with complete schemas
- 5 role-based dashboards with full CRUD operations
- 40+ Blade views with translation support
- 30+ controllers with service layer architecture
- Complete authentication flow (login, register, password reset, email verification)
- Role-based middleware for access control
- Seed data with demo accounts for all roles

---

*GoalHub — Everything your club needs, in one place.*
