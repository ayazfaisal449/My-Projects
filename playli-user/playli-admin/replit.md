# Admin Dashboard Application

## Overview

This is a modern admin dashboard application for managing events, users, payments, and reports. The application features a React frontend with a Node.js/Express backend, using PostgreSQL for data persistence via Drizzle ORM. The dashboard provides comprehensive management capabilities for an event platform called "Playli".

## System Architecture

### Frontend Architecture
- **Framework**: React 18 with TypeScript
- **Routing**: Wouter for client-side routing
- **State Management**: TanStack Query (React Query) for server state management
- **UI Framework**: Radix UI components with shadcn/ui styling system
- **Styling**: Tailwind CSS with custom dark theme
- **Build Tool**: Vite for development and production builds

### Backend Architecture
- **Runtime**: Node.js with Express.js framework
- **Language**: TypeScript with ES modules
- **API Pattern**: RESTful API design
- **Development Server**: Custom Vite integration for hot module replacement

### Database Layer
- **ORM**: Drizzle ORM for type-safe database operations
- **Database**: PostgreSQL (configured for Neon serverless)
- **Migration Strategy**: Drizzle Kit for schema migrations
- **Connection**: Neon serverless driver for PostgreSQL connections

## Key Components

### Data Models
The application manages six primary entities:
- **Users**: Full user profiles with authentication, demographics, and role-based access
- **Events**: Event management with organizers, pricing, and scheduling
- **Payments**: Payment tracking with multiple methods and subscription types
- **Reports**: User-generated reports with moderation workflow
- **Subscriptions**: Subscription plan management
- **Event Messages**: Real-time messaging system for events

### UI Components
- **Layout System**: Responsive sidebar navigation with mobile support
- **Modal System**: Reusable modal components for detailed views and forms
- **Data Visualization**: Custom chart components for dashboard metrics
- **Form Handling**: React Hook Form with Zod validation
- **Responsive Design**: Mobile-first design with Tailwind breakpoints

### API Endpoints
- Dashboard metrics aggregation
- CRUD operations for all entities
- Nested resources (event messages)
- Error handling with standardized responses

## Data Flow

### Client-Server Communication
1. React components use TanStack Query for data fetching
2. API requests go through a centralized request function with error handling
3. Server responds with JSON data or error messages
4. Client updates UI reactively based on server state

### Database Operations
1. Express routes receive HTTP requests
2. Route handlers call storage interface methods
3. Drizzle ORM executes type-safe SQL queries
4. Results are returned through the API layer

### State Management
- Server state managed by TanStack Query with caching
- UI state managed by React hooks
- Form state handled by React Hook Form
- No global client state management needed

## External Dependencies

### Core Dependencies
- **@neondatabase/serverless**: Neon PostgreSQL serverless driver
- **drizzle-orm**: Type-safe ORM with PostgreSQL dialect
- **@tanstack/react-query**: Server state management
- **@radix-ui/***: Comprehensive UI primitive components
- **react-hook-form**: Form handling with validation
- **zod**: Schema validation for forms and API data

### Development Tools
- **drizzle-kit**: Database schema management and migrations
- **tsx**: TypeScript execution for development
- **esbuild**: Production bundling for server code
- **@replit/vite-plugin-***: Replit-specific development plugins

### UI and Styling
- **tailwindcss**: Utility-first CSS framework
- **class-variance-authority**: Component variant management
- **lucide-react**: Modern icon library
- **wouter**: Lightweight client-side routing

## Deployment Strategy

### Development Environment
- Vite development server with HMR for frontend
- tsx for running TypeScript server code
- Integrated development experience with Replit plugins

### Production Build Process
1. Vite builds React frontend to `dist/public`
2. esbuild bundles server code to `dist/index.js`
3. Single Node.js process serves both static files and API

### Database Management
- Environment variable `DATABASE_URL` for connection
- Drizzle migrations stored in `/migrations` directory
- Schema definitions in `/shared/schema.ts` for type sharing

### Environment Configuration
- Development: Uses tsx and Vite dev server
- Production: Serves built assets and API from single process
- Database: Configured for Neon PostgreSQL serverless

## Changelog
- June 28, 2025. Initial setup

## User Preferences

Preferred communication style: Simple, everyday language.