import { useState } from "react";
import { Switch, Route, Redirect } from "wouter";
import { queryClient } from "./lib/queryClient";
import { QueryClientProvider } from "@tanstack/react-query";
import { Toaster } from "@/components/ui/toaster";
import { TooltipProvider } from "@/components/ui/tooltip";
import { NotificationSidebar } from "@/components/notification-sidebar";
import { MobileBottomNav } from "@/components/mobile-bottom-nav";
import { AuthProvider, useAuth } from "@/contexts/AuthContext";
import Dashboard from "@/pages/dashboard";
import Chat from "@/pages/chat";
import Reports from "@/pages/reports";
import EventManagement from "@/pages/event-management";
import TeamManagement from "@/pages/team-management";
import BoostedEvents from "@/pages/boosted-events";
import UserManagement from "@/pages/user-management";
import Settings from "@/pages/settings";
import Notifications from "@/pages/notifications";
import NotFound from "@/pages/not-found";
import Login from "@/pages/login";
import Signup from "@/pages/sign-up";
import ForgotPassword from "@/pages/forgot-password";
import PasswordResetSuccess from "@/pages/password-reset-success";
import UpdatePassword from "@/pages/update-password";
import ApiTest from "@/components/api-test";

// Protected Route Component
function ProtectedRoute({ children }: { children: React.ReactNode }) {
  const { isAuthenticated, isLoading } = useAuth();
  
  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
    );
  }
  
  if (!isAuthenticated) {
    return <Redirect to="/login" />;
  }
  
  return <>{children}</>;
}

function Router({
  onNotificationToggle,
}: {
  onNotificationToggle: () => void;
}) {
  return (
    <Switch>
      <Route path="/" component={() => <Redirect to="/login" />} />
      <Route
        path="/dashboard"
        component={() => (
          <ProtectedRoute>
            <Dashboard onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/chat"
        component={() => (
          <ProtectedRoute>
            <Chat onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/reports"
        component={() => (
          <ProtectedRoute>
            <Reports onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/event-management"
        component={() => (
          <ProtectedRoute>
            <EventManagement onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/team-management"
        component={() => (
          <ProtectedRoute>
            <TeamManagement onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/boosted-events"
        component={() => (
          <ProtectedRoute>
            <BoostedEvents onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/notifications"
        component={() => (
          <ProtectedRoute>
            <Notifications onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/user-management"
        component={() => (
          <ProtectedRoute>
            <UserManagement onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route
        path="/settings"
        component={() => (
          <ProtectedRoute>
            <Settings onNotificationToggle={onNotificationToggle} />
          </ProtectedRoute>
        )}
      />
      <Route path="/login" component={Login} />
       <Route path="/sign-up" component={Signup} />
      <Route path="/forgot-password" component={ForgotPassword} />
      <Route path="/password-reset" component={PasswordResetSuccess} />
      <Route path="/update-password" component={UpdatePassword} />
      <Route path="/api-test" component={ApiTest} />
      <Route component={NotFound} />
    </Switch>
  );
}

function App() {
  const [isNotificationSidebarOpen, setIsNotificationSidebarOpen] =
    useState(false);

  const handleNotificationToggle = () => {
    setIsNotificationSidebarOpen(!isNotificationSidebarOpen);
  };

  return (
    <QueryClientProvider client={queryClient}>
      <AuthProvider>
        <TooltipProvider>
          <Toaster />
          <Router onNotificationToggle={handleNotificationToggle} />

        {/* Global Sidebars */}
        <NotificationSidebar
          isOpen={isNotificationSidebarOpen}
          onClose={() => setIsNotificationSidebarOpen(false)}
        />

        {/* Mobile Bottom Navigation */}
        <MobileBottomNav />
        </TooltipProvider>
      </AuthProvider>
    </QueryClientProvider>
  );
}

export default App;
