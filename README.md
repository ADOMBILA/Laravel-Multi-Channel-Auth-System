# Laravel-Multi-Channel-Auth-System
Production-style Laravel authentication platform with email, phone, OAuth social login, and secure SMS OTP password recovery via Arkesel.
# Laravel Multi-Channel Authentication System

## Project Overview
This project is a comprehensive authentication system built with Laravel that supports flexible login and secure password recovery across multiple channels. It demonstrates real-world authentication architecture including traditional login, phone-based authentication, OAuth social login, and SMS-based password reset using an external SMS gateway.

The primary goal of this project is to showcase practical implementation of authentication flows commonly used in modern SaaS platforms and enterprise-grade applications.

---

## Features
- Email and password authentication
- Phone number and password authentication
- Google and Facebook OAuth social login
- Password reset via Gmail SMTP email delivery
- Password reset via SMS OTP using Arkesel SMS gateway
- Secure OTP hashing and expiration handling
- Phone number normalization to international format
- External API integration with SMS gateway
- Session-based verification flow
- Rate limiting protection against OTP abuse
- Robust error handling and logging for API failures

---

## Tech Stack
- Laravel
- MySQL
- OAuth 2.0
- REST API Integration
- SMTP Email Delivery
- SMS Gateway Integration
- Session-based Authentication
- Password Hashing & Security Best Practices

---

## What This Project Demonstrates
- Deep understanding of authentication system design
- Secure password recovery architecture
- OAuth integration with external identity providers
- Third-party API consumption and error handling
- Security awareness (OTP hashing, expiry, throttling)
- Clean Laravel architecture and reusable service patterns

---

## Authentication Flow Overview

### SMS Password Reset Flow
1. User requests password reset via phone number
2. OTP is generated and securely hashed
3. OTP stored with expiration timestamp
4. SMS sent via Arkesel API
5. User enters OTP for verification
6. Password reset allowed upon successful validation

---

## Installation Guide

### Clone Repository


### Install Dependencies
composer install
npm install
npm run build

### Setup Environment
cp .env.example .env
php artisan key:generate


### Configure Environment Variables
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=

ARKESEL_API_KEY=
ARKESEL_SENDER=


### Run Migrations
php artisan migrate


### Start Application
php artisan serve


---

## Security Note
Sensitive credentials are excluded from the repository using environment configuration. External integrations such as SMTP, OAuth providers, and SMS gateway require valid API credentials for full functionality.

---

## Author Intent
This project was developed to demonstrate practical expertise in building secure, scalable authentication systems with Laravel, including real-world integrations, security-conscious design, and production-style architecture.

