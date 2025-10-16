// import { Switch, Route } from "wouter";
// import { queryClient } from "./lib/queryClient";
// import { QueryClientProvider } from "@tanstack/react-query";
// import { Toaster } from "@/components/ui/toaster";
// import { TooltipProvider } from "@/components/ui/tooltip";
// import Layout from "@/components/layout/Layout";
// import Dashboard from "@/pages/Dashboard";
// import Users from "@/pages/Users";
// import Events from "@/pages/Events";
// import Payments from "@/pages/Payments";
// import Reports from "@/pages/Reports";
// import Settings from "@/pages/Settings";
// import NotFound from "@/pages/not-found";
// import Login from "./pages/login";
// import ForgotPassword from "./pages/forgot-password";
// import PasswordResetSuccess from "./pages/password-reset-success";
// import UpdatePassword from "./pages/update-password";

// function Router() {
//   return (
//     <Layout>
//       <Switch>
//         <Route path="/" component={Dashboard} />
//         <Route path="/dashboard" component={Dashboard} />
//         <Route path="/users" component={Users} />
//         <Route path="/events" component={Events} />
//         <Route path="/payments" component={Payments} />
//         <Route path="/reports" component={Reports} />
//         <Route path="/settings" component={Settings} />
//         <Route path="/login" component={Login} />
//          <Route path="/forgot-password" component={ForgotPassword} />
//           <Route path="/password-reset" component={PasswordResetSuccess} />
//               <Route path="/update-password" component={UpdatePassword} />
//         <Route component={NotFound} />
//       </Switch>
//     </Layout>
//   );
// }

// function App() {
//   return (
//     <QueryClientProvider client={queryClient}>
//       <TooltipProvider>
//         <div className="dark min-h-screen bg-background">
//           <Toaster />
//           <Router />
//         </div>
//       </TooltipProvider>
//     </QueryClientProvider>
//   );
// }

// export default App;
import { Switch, Route, Redirect, useLocation } from "wouter";
import { queryClient } from "./lib/queryClient";
import { QueryClientProvider } from "@tanstack/react-query";
import { Toaster } from "@/components/ui/toaster";
import { TooltipProvider } from "@/components/ui/tooltip";
import Layout from "@/components/layout/Layout";
import Dashboard from "@/pages/Dashboard";
import Users from "@/pages/Users";
import Events from "@/pages/Events";
import Payments from "@/pages/Payments";
import Reports from "@/pages/Reports";
import Settings from "@/pages/Settings";
import NotFound from "@/pages/not-found";
import Login from "./pages/login";
import ForgotPassword from "./pages/forgot-password";
import PasswordResetSuccess from "./pages/password-reset-success";
import UpdatePassword from "./pages/update-password";

function Router() {
  const [location] = useLocation();

  const isAuthRoute =
    location === "/" ||
    location === "/login" ||
    location === "/forgot-password" ||
    location === "/password-reset" ||
    location === "/update-password";

  return isAuthRoute ? (
    <Switch>
      {/* Redirect root '/' to /login */}
      <Route path="/" component={() => <Redirect to="/login" />} />
      <Route path="/login" component={Login} />
      <Route path="/forgot-password" component={ForgotPassword} />
      <Route path="/password-reset" component={PasswordResetSuccess} />
      <Route path="/update-password" component={UpdatePassword} />
      {/* Fallback route */}
      <Route component={Login} />
    </Switch>
  ) : (
    <Layout>
      <Switch>
        <Route path="/dashboard" component={Dashboard} />
        <Route path="/users" component={Users} />
        <Route path="/events" component={Events} />
        
        <Route path="/payments" component={Payments} />
        <Route path="/reports" component={Reports} />
        <Route path="/settings" component={Settings} />
        {/* Fallback route */}
        <Route component={NotFound} />
      </Switch>
    </Layout>
  );
}

function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <TooltipProvider>
        <div className="dark min-h-screen bg-background">
          <Toaster />
          <Router />
        </div>
      </TooltipProvider>
    </QueryClientProvider>
  );
}

export default App;
