# Overview

This is a Laravel 10.x web application framework project that provides a complete foundation for building modern web applications. The project includes authentication scaffolding via Laravel Breeze, frontend tooling with Vite and Tailwind CSS, and Alpine.js for JavaScript interactivity. It's configured as a standard Laravel skeleton application with all the core components needed to start building a web application.

# User Preferences

Preferred communication style: Simple, everyday language.

# System Architecture

## Backend Framework
- **Laravel 10.x**: Full-stack PHP web framework serving as the core application foundation
- **PHP 8.1+**: Minimum PHP version requirement with modern language features
- **MVC Architecture**: Model-View-Controller pattern for organizing application logic
- **Service Container**: Laravel's dependency injection container for managing class dependencies
- **Eloquent ORM**: Database abstraction layer for interacting with databases using object-relational mapping

## Authentication & Authorization
- **Laravel Sanctum**: Token-based authentication system for SPAs and simple APIs
- **Laravel Breeze**: Minimal authentication scaffolding with login, registration, and password reset functionality
- **Session-based Authentication**: Traditional web authentication using Laravel's session management

## Frontend Architecture
- **Blade Templates**: Laravel's templating engine for server-side rendering
- **Vite**: Modern build tool for frontend asset compilation and hot module replacement
- **Tailwind CSS**: Utility-first CSS framework for styling components
- **Alpine.js**: Lightweight JavaScript framework for adding reactivity to HTML templates
- **Axios**: HTTP client library for making API requests from the frontend

## Asset Management
- **Vite Integration**: Laravel Vite plugin for seamless asset building and development
- **PostCSS**: CSS post-processor with Autoprefixer for vendor prefixes
- **Hot Module Replacement**: Development feature for real-time asset updates

## Development Tools
- **Laravel Pint**: Opinionated PHP code formatter for maintaining consistent code style
- **Laravel Sail**: Docker-powered local development environment
- **Composer**: PHP dependency management
- **npm/Node.js**: JavaScript package management and build tooling

## Testing Framework
- **PHPUnit**: Primary testing framework for unit and feature tests
- **Faker**: Library for generating fake data for testing and development
- **Mockery**: Mocking framework for creating test doubles

# External Dependencies

## Core Framework Dependencies
- **Laravel Framework 10.x**: Main web application framework
- **Guzzle HTTP**: HTTP client library for making external API requests
- **Monolog**: Logging library for application logs and debugging
- **Symfony Components**: Various Symfony components used by Laravel core

## Authentication & Security
- **Laravel Sanctum**: API token authentication
- **Laravel Breeze**: Authentication scaffolding
- **CORS Handling**: Fruitcake CORS package for cross-origin request support

## Database & ORM
- **Doctrine DBAL**: Database abstraction layer
- **Eloquent ORM**: Built into Laravel framework for database operations
- **Migration System**: Laravel's database schema versioning

## Frontend Dependencies
- **Tailwind CSS**: Utility-first CSS framework
- **Alpine.js**: Lightweight JavaScript framework
- **Axios**: HTTP client for frontend API communication
- **PostCSS & Autoprefixer**: CSS processing tools

## Development & Testing
- **FakerPHP**: Test data generation
- **PHPUnit**: Testing framework
- **Laravel Pint**: Code formatting
- **Laravel Sail**: Docker development environment
- **Vite**: Frontend build tool

## Utility Libraries
- **Carbon**: Date and time manipulation
- **Ramsey UUID**: UUID generation
- **League CommonMark**: Markdown processing
- **Brick Math**: Arbitrary precision mathematics