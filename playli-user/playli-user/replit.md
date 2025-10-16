# Playli Event Management Application

## Overview

This is a full-stack sports event management application built with React, Express, and PostgreSQL. The application allows users to create, manage, and participate in sports events with features like event boosting, chat functionality, and comprehensive event tracking.

## User Preferences

Preferred communication style: Simple, everyday language.

## Recent Changes (July 2025)

✓ Dashboard redesigned with sports gallery, stats cards, analytics chart, and search events sidebar
✓ Event form converted to separate component instead of modal dialog
✓ Mobile navigation fixed with bottom navigation bar for better mobile experience
✓ Added proper mobile padding to all pages to accommodate bottom navigation
✓ Implemented comprehensive dashboard with real-time analytics visualization
✓ Fixed Search Events section visibility on mobile devices (now responsive)
✓ Updated analytics chart to match provided design with proper bars, curved line, and grid
✓ Implemented complete chat module with friend list, messaging interface, and profile sidebar
✓ Chat module fully responsive with mobile-first design and proper navigation
✓ Fixed onFriendsToggle reference errors and cleaned up component props
✓ Added responsive friends sidebar component to dashboard and event management modules
✓ Implemented mobile overlay friends sidebar with toggle button in header
✓ Friends sidebar shows on desktop by default and as mobile overlay on smaller screens
✓ Added friends toggle button (Users icon) in header for mobile devices only
✓ Fixed mobile friends sidebar CSS classes for proper visibility
✓ Created comprehensive Team Management module with My Teams, Invited Players, Match Results, and Received Invitations tabs
✓ Implemented Boosted Events module with table layout showing event details, payment methods, and plan types
✓ Added Team Management and Boosted Events navigation to header and routing system
✓ All new modules include responsive friends sidebar integration
✓ Added interactive Team Management features: Create Team form, team detail modal, invite detail modal
✓ Implemented match result form for updating team match scores and details
✓ Created full functionality for all tabs: My Teams (cards), Invited Players (stats + table), Match Results (cards), Received Invitations (cards)
✓ All modals and forms are fully responsive with mobile-first design
✓ Team Management module now matches provided design specifications with complete interactivity
✓ Updated Team Management to use same tab styling as Event Management module
✓ Changed team detail view from modal to inline view under My Teams tab
✓ Created TeamTabs component matching EventTabs design for consistent UI
✓ Team cards now show detail view inline when clicked, with back navigation
✓ Updated all Team Management card styles to match design specifications (icons positioned in front of titles)
✓ Fixed Received Invitations cards with accept/reject buttons positioned correctly
✓ Updated My Teams cards with proper icon placement and action buttons layout
✓ Created comprehensive User Management module with data table and user detail views
✓ Added User Management navigation to header with User icon
✓ Built Reports module with form fields, reason badges, and submit functionality
✓ All new modules are fully responsive and include friends sidebar integration
✓ Updated invite detail modal styling to match provided design specifications
✓ Fixed missing TrendingUp import error in Team Management module
✓ Added comprehensive logout functionality with profile dropdown in header (desktop and mobile)
✓ Fixed Reports module with proper Select dropdowns, date/time inputs, and Textarea components
✓ Updated all Team Management card styling with icons positioned in front of titles (not overlaid)
✓ Completed Settings module with RadioGroup for payment methods and form fields
✓ All modules now have consistent responsive design and proper component imports
✓ Updated mobile bottom navigation to show all modules through a "More" menu system
✓ Fixed data table headers and input field backgrounds to use consistent #112032 color
✓ Updated friends sidebar background to use #112032 color consistently
✓ All search input fields now use consistent styling across all modules
✓ Updated mobile bottom navigation to show all 9 modules in single compact row
✓ Removed extra spaces and made icons smaller (3x3) with tiny text (8px) for optimal mobile layout
✓ Made Settings page fully responsive with mobile-optimized layout and grid systems
✓ Added logout functionality directly in Settings sidebar for easy access
✓ All form fields in ProfileInformation component now use consistent #112032 background
✓ Settings page responsive design: profile card, menu items, and content areas all adapt to mobile screens
✓ Updated all dialog components to use consistent dark background (playli-primary-dark) and smaller sizes
✓ All dialog modals now have uniform styling with reduced max-width for better mobile experience
✓ Role and Sports Type management tables now have dark background wrapper for consistent design
✓ Fixed camera icon for profile image editing capability in Settings page
✓ Added logout functionality accessible from mobile Settings popover navigation
✓ Updated Event Management and Team Management tabs for consistent styling
✓ Active tabs now show both icon and title in green color (playli-accent background)
✓ Both tab components now use responsive design with mobile-friendly layout
✓ Tabs show only icons on mobile and full labels on desktop (sm:inline)
✓ Updated all card and table backgrounds to use consistent #112032 color (playli-primary-dark)
✓ Applied uniform background color across all components: cards, tables, forms, and modals
✓ Updated CSS variables to make playli-primary-dark the default card background
✓ All dashboard cards, team cards, user cards, and data tables now use #112032 background
✓ Created comprehensive event viewing dialog system with nested functionality
✓ Event Detail Modal opens from "All Events" tab with full event information
✓ Requested Event Detail Modal opens from "Requested Events" tab showing participants with accept/reject buttons
✓ User Rating Modal allows viewing user details and rating system (4/5 stars display)
✓ User Feedback Modal provides interactive rating interface with animated feedback illustration
✓ All event dialogs are fully responsive and use consistent dark theme styling
✓ Implemented nested dialog flow: View Event → User Selection → Rating → Feedback submission
✓ Updated Event Form with conditional team selection (only shows when Event Type is "Public")
✓ Added boost event confirmation dialog with rocket animation and Yes/No options
✓ Created boost event plan selection with Light, Standard, and Pro boost options
✓ Implemented payment method dialog with Credit Card and Pal radio button selection
✓ Added comprehensive cancel event workflow: confirmation → reason → success dialogs
✓ All new dialogs use consistent playli-primary-dark background and are fully responsive
✓ Event form "Add" button now triggers boost confirmation instead of direct creation
✓ Cancel button in events now opens multi-step cancellation process with penalty warning
✓ Fixed sports type multiselect dropdown with checkboxes and proper selection display
✓ Added team hover sub-dropdown with checkboxes for Thunder Strikers and Alex Hopers options
✓ Made event tabs (Your Events, All Events, Requested Events, Received Invitation) fully responsive
✓ Moved boost plan cards to appear under "Your Events" tab instead of in dialog modal
✓ Added Card wrapper for "Your Events" datatable with #112032 background
✓ Updated table body background to #112032 for "Your Events" tab
✓ Light green header background remains for "Your Events" datatable only
✓ Completely redesigned header to be fully responsive for all devices
✓ Fixed multiselect dropdown functionality with proper event handling
✓ Added notification popover with real-time notifications display
✓ Mobile menu now includes Friends access when available
✓ Header adapts to different screen sizes with appropriate spacing and sizing
✓ All components optimized for mobile and desktop responsiveness
✓ Created mobile bottom navigation with all 7 required modules
✓ Mobile menu button now only opens Friends module as requested
✓ Added mobile padding (pb-20 lg:pb-6) to all pages for bottom navigation space
✓ Bottom navigation shows: Dashboard, Events, Teams, Boosted, Users, Reports, Chat
✓ Updated bottom navigation to show only icons (no text labels)
✓ Active module icon displays in green color (playli-accent)

## System Architecture

### Frontend Architecture
- **Framework**: React 18 with TypeScript
- **Routing**: Wouter for client-side routing
- **State Management**: TanStack Query (React Query) for server state management
- **UI Framework**: shadcn/ui components built on Radix UI primitives
- **Styling**: Tailwind CSS with custom design system
- **Build Tool**: Vite for development and production builds

### Backend Architecture
- **Runtime**: Node.js with Express.js framework
- **Language**: TypeScript with ES modules
- **API Pattern**: RESTful API with `/api` prefix
- **Middleware**: JSON parsing, URL encoding, request logging, and error handling
- **Development**: Hot reload with Vite integration in development mode

### Database Architecture
- **Database**: PostgreSQL via Neon Database
- **ORM**: Drizzle ORM for type-safe database operations
- **Schema Management**: Drizzle Kit for migrations and schema management
- **Connection**: @neondatabase/serverless for serverless PostgreSQL connections

## Key Components

### User Management
- User authentication system with username/password
- User profiles with avatars and status tracking
- Friend management system for social features

### Event Management
- Comprehensive event creation with multiple sports types
- Event categorization (Your Events, All Events, Requested Events, Received Invitations)
- Event boosting system with paid promotion tiers
- Event status tracking (Active, Completed, Cancelled, Pending, Rejected, Requested)
- Location-based event organization
- Age range and gender filtering
- Team assignment capabilities

### UI/UX Components
- Responsive design with mobile-first approach
- Custom color scheme with Playli branding
- Comprehensive component library with consistent styling
- Modal systems for event creation and boosting
- Data tables for event listing and management
- Navigation with tab-based interface

### Chat and Social Features
- Friends sidebar with search functionality
- Real-time status indicators
- Chat integration (foundation implemented)

## Data Flow

### Client-Server Communication
1. Frontend makes API requests to `/api/*` endpoints
2. Express server handles routing and business logic
3. Drizzle ORM manages database operations
4. Response data flows back through the same chain

### State Management
1. TanStack Query handles server state caching and synchronization
2. Local component state manages UI interactions
3. Form state managed through React Hook Form with Zod validation

### Database Operations
1. Shared schema definitions ensure type safety across frontend and backend
2. Drizzle ORM provides type-safe database queries
3. Migration system handles schema changes

## External Dependencies

### Core Dependencies
- **@neondatabase/serverless**: Serverless PostgreSQL database connection
- **drizzle-orm**: Type-safe database ORM
- **@tanstack/react-query**: Server state management
- **@radix-ui/***: Unstyled, accessible UI primitives
- **tailwindcss**: Utility-first CSS framework
- **wouter**: Lightweight React router

### Development Tools
- **vite**: Build tool and development server
- **tsx**: TypeScript execution for Node.js
- **drizzle-kit**: Database schema management
- **@replit/vite-plugin-***: Replit-specific development tools

### UI and Styling
- **class-variance-authority**: Component variant management
- **clsx**: Conditional className utility
- **tailwind-merge**: Tailwind class merging utility
- **lucide-react**: Icon library

## Deployment Strategy

### Development Environment
- Vite development server with hot module replacement
- Express server with TypeScript compilation via tsx
- Database migrations applied via Drizzle Kit
- Replit-specific development tools for cloud development

### Production Build
1. Frontend assets built via Vite to `dist/public`
2. Backend compiled via esbuild to `dist/index.js`
3. Single production server serves both static assets and API
4. Environment variables manage database connections
5. PostgreSQL database hosted on Neon for production scaling

### Build Process
- `npm run dev`: Development mode with hot reload
- `npm run build`: Production build of both frontend and backend
- `npm start`: Production server execution
- `npm run db:push`: Database schema synchronization

The application follows a monorepo structure with clear separation between client, server, and shared code, enabling efficient development and deployment workflows.